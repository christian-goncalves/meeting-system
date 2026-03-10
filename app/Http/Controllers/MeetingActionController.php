<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingAction;
use App\Models\MeetingParticipant;
use App\Models\History;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Routing\Controller as BaseController;

class MeetingActionController extends BaseController
{
    private function logHistory($entityType, $entityId, $action, $description)
    {
        $history = new History();
        $history->entity_type = $entityType;
        $history->entity_id = $entityId;
        $history->action = $action;
        $history->id_user = auth()->id();
        $history->description = $description;
        $history->save();
    }

    private function createNotification($idUser, $title, $message)
    {
        $notification = new Notification();
        $notification->id_user = $idUser;
        $notification->title = $title;
        $notification->message = $message;
        $notification->is_read = false;
        $notification->save();
    }

    private function shouldNotifyDueDateSoon($dueDate, $status)
    {
        if ($status === 'completed') {
            return false;
        }

        $dueTimestamp = strtotime($dueDate);
        if (!$dueTimestamp) {
            return false;
        }

        $now = time();
        $oneDayAhead = $now + (24 * 60 * 60);

        return $dueTimestamp >= $now && $dueTimestamp <= $oneDayAhead;
    }

    public function index($id, Request $request)
    {
        try {
            $idMeeting = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeeting);
        if (!$meeting) {
            abort(404);
        }

        $query = MeetingAction::where('id_meeting', $meeting->id)->with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        if ($request->filled('id_user')) {
            $query->where('id_user', $request->id_user);
        }

        $actions = $query->orderBy('due_date', 'asc')->paginate(3);

        $data = [
            'subtitle' => 'Ações da Reunião',
            'meeting' => $meeting,
            'actions' => $actions,
        ];

        return view('meeting_action.index', $data);
    }

    public function create($id)
    {
        try {
            $idMeeting = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeeting);
        if (!$meeting) {
            abort(404);
        }

        $participants = MeetingParticipant::where('id_meeting', $meeting->id)->with('user')->get();
        if ($participants->count() === 0) {
            return redirect()->route('meeting.action.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Cadastre participantes na reuniao antes de criar a acao.');
        }

        $data = [
            'subtitle' => 'Adicionar Ação',
            'meeting' => $meeting,
            'participants' => $participants,
        ];

        return view('meeting_action.create', $data);
    }

    public function createSubmit(Request $request, $id)
    {
        try {
            $idMeeting = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeeting);
        if (!$meeting) {
            abort(404);
        }

        $messages = [
            'id_user.required' => 'O responsável é obrigatório.',
            'id_user.integer' => 'O responsável informado é inválido.',
            'id_user.exists' => 'O responsável selecionado não existe.',
            'title.required' => 'O título da ação é obrigatório.',
            'title.min' => 'O título da ação deve ter no mínimo 3 caracteres.',
            'title.max' => 'O título da ação deve ter no máximo 150 caracteres.',
            'description.required' => 'A descrição da ação é obrigatória.',
            'due_date.required' => 'A data de vencimento é obrigatória.',
            'due_date.date' => 'A data de vencimento é inválida.',
            'status.required' => 'O status da ação é obrigatório.',
            'status.in' => 'O status da ação é inválido.',
        ];

        $validated = $request->validate([
            'id_user' => 'required|integer|exists:users,id',
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed',
        ], $messages);

        $participant = MeetingParticipant::where('id_meeting', $meeting->id)
            ->where('id_user', $validated['id_user'])
            ->first();
        if (!$participant) {
            return redirect()->back()
                ->withInput()
                ->with('server_error', 'O responsável deve ser um participante da reuniao.');
        }

        $action = new MeetingAction();
        $action->id_meeting = $meeting->id;
        $action->id_user = $validated['id_user'];
        $action->title = $validated['title'];
        $action->description = $validated['description'];
        $action->due_date = $validated['due_date'];
        $action->status = $validated['status'];
        $action->save();

        $this->logHistory(
            'meeting_action',
            $action->id,
            'create',
            'Acao criada: ' . $action->title . '.'
        );

        $this->createNotification(
            $action->id_user,
            'Acao atribuida',
            'Uma acao foi atribuida a voce: ' . $action->title . '.'
        );

        if ($this->shouldNotifyDueDateSoon($action->due_date, $action->status)) {
            $this->createNotification(
                $action->id_user,
                'Acao proxima do vencimento',
                'A acao "' . $action->title . '" esta proxima do vencimento.'
            );
        }

        return redirect()->route('meeting.action.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Ação adicionada com sucesso.');
    }

    public function destroySubmit(Request $request, $idMeeting, $idAction)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idActionDec = Crypt::decrypt($idAction);
        } catch (\Exception $e) {
            abort(404);
        }

        $action = MeetingAction::where('id', $idActionDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$action) {
            abort(404);
        }

        $action->delete();

        $this->logHistory(
            'meeting_action',
            $action->id,
            'delete',
            'Acao removida: ' . $action->title . '.'
        );

        return redirect()->route('meeting.action.index', ['id' => Crypt::encrypt($idMeetingDec)])
            ->with('message', 'Ação removida com sucesso.');
    }

    public function edit($idMeeting, $idAction)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idActionDec = Crypt::decrypt($idAction);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $action = MeetingAction::where('id', $idActionDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$action) {
            abort(404);
        }

        $participants = MeetingParticipant::where('id_meeting', $meeting->id)->with('user')->get();
        if ($participants->count() === 0) {
            return redirect()->route('meeting.action.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Cadastre participantes na reuniao antes de editar a acao.');
        }

        $data = [
            'subtitle' => 'Editar Ação',
            'meeting' => $meeting,
            'action' => $action,
            'participants' => $participants,
        ];

        return view('meeting_action.edit', $data);
    }

    public function editSubmit(Request $request, $idMeeting, $idAction)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idActionDec = Crypt::decrypt($idAction);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $action = MeetingAction::where('id', $idActionDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$action) {
            abort(404);
        }

        $messages = [
            'id_user.required' => 'O responsável é obrigatório.',
            'id_user.integer' => 'O responsável informado é inválido.',
            'id_user.exists' => 'O responsável selecionado não existe.',
            'title.required' => 'O título da ação é obrigatório.',
            'title.min' => 'O título da ação deve ter no mínimo 3 caracteres.',
            'title.max' => 'O título da ação deve ter no máximo 150 caracteres.',
            'description.required' => 'A descrição da ação é obrigatória.',
            'due_date.required' => 'A data de vencimento é obrigatória.',
            'due_date.date' => 'A data de vencimento é inválida.',
            'status.required' => 'O status da ação é obrigatório.',
            'status.in' => 'O status da ação é inválido.',
        ];

        $validated = $request->validate([
            'id_user' => 'required|integer|exists:users,id',
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed',
        ], $messages);

        $participant = MeetingParticipant::where('id_meeting', $meeting->id)
            ->where('id_user', $validated['id_user'])
            ->first();
        if (!$participant) {
            return redirect()->back()
                ->withInput()
                ->with('server_error', 'O responsável deve ser um participante da reuniao.');
        }

        $oldTitle = $action->title;
        $action->id_user = $validated['id_user'];
        $action->title = $validated['title'];
        $action->description = $validated['description'];
        $action->due_date = $validated['due_date'];
        $action->status = $validated['status'];
        $action->save();

        $this->logHistory(
            'meeting_action',
            $action->id,
            'update',
            'Acao atualizada: ' . $oldTitle . ' -> ' . $action->title . '.'
        );

        $this->createNotification(
            $action->id_user,
            'Acao atribuida',
            'Uma acao foi atribuida/atualizada para voce: ' . $action->title . '.'
        );

        if ($this->shouldNotifyDueDateSoon($action->due_date, $action->status)) {
            $this->createNotification(
                $action->id_user,
                'Acao proxima do vencimento',
                'A acao "' . $action->title . '" esta proxima do vencimento.'
            );
        }

        return redirect()->route('meeting.action.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Ação atualizada com sucesso.');
    }
}
