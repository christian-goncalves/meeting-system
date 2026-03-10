<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingParticipant;
use App\Models\History;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Routing\Controller as BaseController;

class MeetingParticipantController extends BaseController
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

        $participants = MeetingParticipant::where('id_meeting', $meeting->id)->with('user')->paginate(3);

        $data = [
            'subtitle' => 'Participantes da reunião',
            'meeting' => $meeting,
            'participants' => $participants,
        ];

        return view('meeting_participant.index', $data);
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

        $users = User::orderBy('name', 'asc')->get();

        $data = [
            'subtitle' => 'Adicionar participante',
            'meeting' => $meeting,
            'users' => $users,
        ];

        return view('meeting_participant.create', $data);
    }

    public function createSubmit(Request $request, $id)
    {
        try {
            $idMeeting = Crypt::decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $messages = [
            'id_user.required' => 'O usuário é obrigatório.',
            'id_user.exists' => 'O usuário selecionado não existe.',
            'role.required' => 'O papel é obrigatório.',
            'role.in' => 'O papel selecionado é inválido.',
            'attendance.required' => 'A presença é obrigatória.',
            'attendance.in' => 'O status de presença é inválido.',
        ];

        $validated = $request->validate([
            'id_user' => 'required|exists:users,id',
            'role' => 'required|in:organizer,participant,guest',
            'attendance' => 'required|in:present,absent',
        ], $messages);

        $meeting = Meeting::find($idMeeting);
        if (!$meeting) {
            abort(404);
        }

        $participant = new MeetingParticipant();
        $participant->id_meeting = $meeting->id;
        $participant->id_user = $validated['id_user'];
        $participant->role = $validated['role'];
        $participant->attendance = $validated['attendance'];
        $participant->save();

        $this->logHistory(
            'meeting_participant_attendance',
            $participant->id,
            'create',
            'Participante criado com presenca inicial: ' . $participant->attendance . '.'
        );

        return redirect()->route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Participante adicionado com sucesso.');
    }

    public function destroySubmit(Request $request, $idMeeting, $idParticipant)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idParticipantDec = Crypt::decrypt($idParticipant);
        } catch (\Exception $e) {
            abort(404);
        }

        $participant = MeetingParticipant::where('id', $idParticipantDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$participant) {
            abort(404);
        }

        $participant->delete();

        return redirect()->route('meeting.participant.index', ['id' => Crypt::encrypt($idMeetingDec)])
            ->with('message', 'Participante removido com sucesso.');
    }

    public function edit($idMeeting, $idParticipant)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idParticipantDec = Crypt::decrypt($idParticipant);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $participant = MeetingParticipant::where('id', $idParticipantDec)->where('id_meeting', $idMeetingDec)->with('user')->first();
        if (!$participant) {
            abort(404);
        }

        $data = [
            'subtitle' => 'Editar participante',
            'meeting' => $meeting,
            'participant' => $participant,
        ];

        return view('meeting_participant.edit', $data);
    }

    public function editSubmit(Request $request, $idMeeting, $idParticipant)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idParticipantDec = Crypt::decrypt($idParticipant);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $participant = MeetingParticipant::where('id', $idParticipantDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$participant) {
            abort(404);
        }

        $messages = [
            'role.required' => 'O papel é obrigatório.',
            'role.in' => 'O papel selecionado é inválido.',
        ];

        $validated = $request->validate([
            'role' => 'required|in:organizer,participant,guest',
        ], $messages);

        $participant->role = $validated['role'];
        $participant->save();

        return redirect()->route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Participante atualizado com sucesso.');
    }

    public function attendance($idMeeting, $idParticipant)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idParticipantDec = Crypt::decrypt($idParticipant);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $participant = MeetingParticipant::where('id', $idParticipantDec)->where('id_meeting', $idMeetingDec)->with('user')->first();
        if (!$participant) {
            abort(404);
        }

        if ($meeting->status !== 'finished') {
            return redirect()->route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'A presenca oficial so pode ser atualizada apos o encerramento da reuniao.');
        }

        $data = [
            'subtitle' => 'Atualizar Presenca',
            'meeting' => $meeting,
            'participant' => $participant,
        ];

        return view('meeting_participant.attendance', $data);
    }

    public function attendanceSubmit(Request $request, $idMeeting, $idParticipant)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idParticipantDec = Crypt::decrypt($idParticipant);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $participant = MeetingParticipant::where('id', $idParticipantDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$participant) {
            abort(404);
        }

        if ($meeting->status !== 'finished') {
            return redirect()->route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'A presenca oficial so pode ser atualizada apos o encerramento da reuniao.');
        }

        $messages = [
            'attendance.required' => 'A presença é obrigatória.',
            'attendance.in' => 'O status de presença é inválido.',
        ];

        $validated = $request->validate([
            'attendance' => 'required|in:present,absent',
        ], $messages);

        $oldAttendance = $participant->attendance;
        $participant->attendance = $validated['attendance'];
        $participant->save();

        $this->logHistory(
            'meeting_participant_attendance',
            $participant->id,
            'update',
            'Presenca alterada de ' . $oldAttendance . ' para ' . $participant->attendance . '.'
        );

        return redirect()->route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Presenca atualizada com sucesso.');
    }
}
