<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingAgenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Routing\Controller as BaseController;

class MeetingAgendaController extends BaseController
{
    public function index($id)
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

        $agendas = MeetingAgenda::where('id_meeting', $meeting->id)->orderBy('sort_order', 'asc')->paginate(15);

        $data = [
            'subtitle' => 'Pautas da Reunião',
            'meeting' => $meeting,
            'agendas' => $agendas,
        ];

        return view('meeting_agenda.index', $data);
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

        if ($meeting->status === 'finished') {
            return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Nao e permitido alterar pautas em reuniao finalizada.');
        }

        $data = [
            'subtitle' => 'Adicionar Pauta',
            'meeting' => $meeting,
        ];

        return view('meeting_agenda.create', $data);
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

        if ($meeting->status === 'finished') {
            return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Nao e permitido alterar pautas em reuniao finalizada.');
        }

        $messages = [
            'title.required' => 'O título da pauta é obrigatório.',
            'title.min' => 'O título da pauta deve ter no mínimo 3 caracteres.',
            'title.max' => 'O título da pauta deve ter no máximo 150 caracteres.',
            'description.required' => 'A descrição da pauta é obrigatória.',
            'sort_order.required' => 'A ordem é obrigatória.',
            'sort_order.integer' => 'A ordem deve ser um número inteiro.',
        ];

        $validated = $request->validate([
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'sort_order' => 'required|integer',
        ], $messages);

        $agenda = new MeetingAgenda();
        $agenda->id_meeting = $meeting->id;
        $agenda->title = $validated['title'];
        $agenda->description = $validated['description'];
        $agenda->sort_order = $validated['sort_order'];
        $agenda->save();

        return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Pauta adicionada com sucesso.');
    }

    public function destroySubmit(Request $request, $idMeeting, $idAgenda)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idAgendaDec = Crypt::decrypt($idAgenda);
        } catch (\Exception $e) {
            abort(404);
        }

        $agenda = MeetingAgenda::where('id', $idAgendaDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$agenda) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        if ($meeting->status === 'finished') {
            return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($idMeetingDec)])
                ->with('server_error', 'Nao e permitido alterar pautas em reuniao finalizada.');
        }

        $agenda->delete();

        return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($idMeetingDec)])
            ->with('message', 'Pauta removida com sucesso.');
    }

    public function edit($idMeeting, $idAgenda)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idAgendaDec = Crypt::decrypt($idAgenda);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        if ($meeting->status === 'finished') {
            return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Nao e permitido alterar pautas em reuniao finalizada.');
        }

        $agenda = MeetingAgenda::where('id', $idAgendaDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$agenda) {
            abort(404);
        }

        $data = [
            'subtitle' => 'Editar Pauta',
            'meeting' => $meeting,
            'agenda' => $agenda,
        ];

        return view('meeting_agenda.edit', $data);
    }

    public function editSubmit(Request $request, $idMeeting, $idAgenda)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idAgendaDec = Crypt::decrypt($idAgenda);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        if ($meeting->status === 'finished') {
            return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Nao e permitido alterar pautas em reuniao finalizada.');
        }

        $agenda = MeetingAgenda::where('id', $idAgendaDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$agenda) {
            abort(404);
        }

        $messages = [
            'title.required' => 'O título da pauta é obrigatório.',
            'title.min' => 'O título da pauta deve ter no mínimo 3 caracteres.',
            'title.max' => 'O título da pauta deve ter no máximo 150 caracteres.',
            'description.required' => 'A descrição da pauta é obrigatória.',
            'sort_order.required' => 'A ordem é obrigatória.',
            'sort_order.integer' => 'A ordem deve ser um número inteiro.',
        ];

        $validated = $request->validate([
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'sort_order' => 'required|integer',
        ], $messages);

        $agenda->title = $validated['title'];
        $agenda->description = $validated['description'];
        $agenda->sort_order = $validated['sort_order'];
        $agenda->save();

        return redirect()->route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Pauta atualizada com sucesso.');
    }
}
