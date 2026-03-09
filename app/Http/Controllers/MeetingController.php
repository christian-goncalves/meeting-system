<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Organization;
use App\Models\MeetingParticipant;
use App\Models\MeetingAgenda;
use App\Models\MeetingMinute;
use App\Models\MeetingAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Crypt;

class MeetingController extends BaseController
{
    private function canTransitionStatus($currentStatus, $newStatus)
    {
        if ($currentStatus === $newStatus) {
            return true;
        }

        $allowedTransitions = [
            'scheduled' => ['in_progress', 'cancelled'],
            'in_progress' => ['finished', 'cancelled'],
            'finished' => [],
            'cancelled' => [],
        ];

        if (!isset($allowedTransitions[$currentStatus])) {
            return false;
        }

        return in_array($newStatus, $allowedTransitions[$currentStatus], true);
    }

    public function index(Request $request)
    {
        $query = Meeting::with(['organization']);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('meeting_date')) {
            $query->whereDate('meeting_date', $request->meeting_date);
        }

        if ($request->filled('id_organization')) {
            $query->where('id_organization', $request->id_organization);
        }

        $meetings = $query->orderBy('meeting_date', 'desc')->paginate(15);

        $data = [
            'subtitle' => 'Reunioes',
            'meetings' => $meetings,
        ];

        return view('meeting.index', $data);
    }

    public function createMeeting()
    {
        $data = [
            'subtitle' => 'Criar Reuniao',
            'organizations' => Organization::orderBy('name', 'asc')->get(),
        ];

        return view('meeting.create', $data);
    }

    public function createSubmit(Request $request)
    {
        $request->validate([
            'id_organization' => 'required|integer',
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'meeting_date' => 'required|date',
            'location' => 'required|min:3|max:150',
            'status' => 'required|in:scheduled',
        ], [
            'id_organization.required' => 'A organizacao e obrigatoria.',
            'id_organization.integer' => 'A organizacao informada e invalida.',
            'title.required' => 'O titulo da reuniao e obrigatorio.',
            'title.min' => 'O titulo da reuniao deve ter no minimo 3 caracteres.',
            'title.max' => 'O titulo da reuniao deve ter no maximo 150 caracteres.',
            'description.required' => 'A descricao da reuniao e obrigatoria.',
            'meeting_date.required' => 'A data da reuniao e obrigatoria.',
            'meeting_date.date' => 'A data da reuniao e invalida.',
            'location.required' => 'O local da reuniao e obrigatorio.',
            'location.min' => 'O local da reuniao deve ter no minimo 3 caracteres.',
            'location.max' => 'O local da reuniao deve ter no maximo 150 caracteres.',
            'status.required' => 'O status da reuniao e obrigatorio.',
            'status.in' => 'A reuniao deve ser criada com status agendada.',
        ]);

        $meeting = new Meeting();
        $meeting->id_organization = $request->id_organization;
        $meeting->title = $request->title;
        $meeting->description = $request->description;
        $meeting->meeting_date = $request->meeting_date;
        $meeting->location = $request->location;
        $meeting->status = $request->status;

        $meeting->id_created_by = auth()->id();
        $meeting->save();

        $data = [
            'subtitle' => 'Reuniao Criada',
            'message' => 'Reuniao criada com sucesso.',
            'id' => Crypt::encrypt($meeting->id),
        ];

        return view('meeting.success', $data);
    }

    public function meetingDetails($id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::with(['organization'])->find($decryptedId);
        if (!$meeting) {
            abort(404);
        }
        // Dashboard counters
        $totalParticipants = MeetingParticipant::where('id_meeting', $meeting->id)->count();
        $totalAgendas = MeetingAgenda::where('id_meeting', $meeting->id)->count();
        $totalMinutes = MeetingMinute::where('id_meeting', $meeting->id)->count();
        $totalActions = MeetingAction::where('id_meeting', $meeting->id)->count();
        $actionsCompleted = MeetingAction::where('id_meeting', $meeting->id)->where('status', 'completed')->count();
        $actionsPending = MeetingAction::where('id_meeting', $meeting->id)->whereIn('status', ['pending','in_progress'])->count();

        $data = [
            'subtitle' => 'Detalhes da Reuniao',
            'meeting' => $meeting,
            'totalParticipants' => $totalParticipants,
            'totalAgendas' => $totalAgendas,
            'totalMinutes' => $totalMinutes,
            'totalActions' => $totalActions,
            'actionsCompleted' => $actionsCompleted,
            'actionsPending' => $actionsPending,
        ];

        return view('meeting.details', $data);
    }

    public function edit($id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($decryptedId);
        if (!$meeting) {
            abort(404);
        }

        $data = [
            'subtitle' => 'Editar Reuniao',
            'meeting' => $meeting,
            'organizations' => Organization::orderBy('name', 'asc')->get(),
        ];

        return view('meeting.edit', $data);
    }

    public function editSubmit(Request $request, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($decryptedId);
        if (!$meeting) {
            abort(404);
        }

        $validated = $request->validate([
            'id_organization' => 'required|integer',
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'meeting_date' => 'required|date',
            'location' => 'required|min:3|max:150',
            'status' => 'required|in:scheduled,in_progress,finished,cancelled',
        ], [
            'id_organization.required' => 'A organizacao e obrigatoria.',
            'id_organization.integer' => 'A organizacao informada e invalida.',
            'title.required' => 'O titulo da reuniao e obrigatorio.',
            'title.min' => 'O titulo da reuniao deve ter no minimo 3 caracteres.',
            'title.max' => 'O titulo da reuniao deve ter no maximo 150 caracteres.',
            'description.required' => 'A descricao da reuniao e obrigatoria.',
            'meeting_date.required' => 'A data da reuniao e obrigatoria.',
            'meeting_date.date' => 'A data da reuniao e invalida.',
            'location.required' => 'O local da reuniao e obrigatorio.',
            'location.min' => 'O local da reuniao deve ter no minimo 3 caracteres.',
            'location.max' => 'O local da reuniao deve ter no maximo 150 caracteres.',
            'status.required' => 'O status da reuniao e obrigatorio.',
            'status.in' => 'O status da reuniao e invalido.',
        ]);

        if (!$this->canTransitionStatus($meeting->status, $validated['status'])) {
            return redirect()->back()
                ->withInput()
                ->with('server_error', 'Transicao de status invalida para esta reuniao.');
        }

        $meeting->id_organization = $validated['id_organization'];
        $meeting->title = $validated['title'];
        $meeting->description = $validated['description'];
        $meeting->meeting_date = $validated['meeting_date'];
        $meeting->location = $validated['location'];
        $meeting->status = $validated['status'];
        $meeting->save();

        return redirect()->route('meeting.index')
            ->with('message', 'Reuniao atualizada com sucesso.');
    }

    public function startSubmit(Request $request, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($decryptedId);
        if (!$meeting) {
            abort(404);
        }

        if (!$this->canTransitionStatus($meeting->status, 'in_progress')) {
            return redirect()->route('meeting.details', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Nao foi possivel iniciar a reuniao no status atual.');
        }

        $meeting->status = 'in_progress';
        $meeting->save();

        return redirect()->route('meeting.details', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Reuniao iniciada com sucesso.');
    }

    public function finishSubmit(Request $request, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($decryptedId);
        if (!$meeting) {
            abort(404);
        }

        if (!$this->canTransitionStatus($meeting->status, 'finished')) {
            return redirect()->route('meeting.details', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Nao foi possivel encerrar a reuniao no status atual.');
        }

        $meeting->status = 'finished';
        $meeting->save();

        return redirect()->route('meeting.details', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Reuniao encerrada com sucesso.');
    }
}
