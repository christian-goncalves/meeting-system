<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingMinute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Routing\Controller as BaseController;

class MeetingMinuteController extends BaseController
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

        $minutes = MeetingMinute::where('id_meeting', $meeting->id)->with('user')->orderBy('created_at', 'asc')->paginate(15);

        $data = [
            'subtitle' => 'Atas da Reunião',
            'meeting' => $meeting,
            'minutes' => $minutes,
        ];

        return view('meeting_minute.index', $data);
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

        $totalMinutes = MeetingMinute::where('id_meeting', $meeting->id)->count();
        if ($totalMinutes > 0) {
            return redirect()->route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Esta reuniao ja possui ata registrada.');
        }

        $data = [
            'subtitle' => 'Adicionar Ata',
            'meeting' => $meeting,
        ];

        return view('meeting_minute.create', $data);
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

        $totalMinutes = MeetingMinute::where('id_meeting', $meeting->id)->count();
        if ($totalMinutes > 0) {
            return redirect()->route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)])
                ->with('server_error', 'Esta reuniao ja possui ata registrada.');
        }

        $messages = [
            'content.required' => 'O conteúdo da ata é obrigatório.',
            'content.min' => 'O conteúdo da ata deve ter no mínimo 3 caracteres.',
        ];

        $validated = $request->validate([
            'content' => 'required|min:3',
        ], $messages);

        $minute = new MeetingMinute();
        $minute->id_meeting = $meeting->id;

        $minute->id_user = auth()->id();
        $minute->content = $validated['content'];
        $minute->save();

        return redirect()->route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Ata adicionada com sucesso.');
    }

    public function destroySubmit(Request $request, $idMeeting, $idMinute)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idMinuteDec = Crypt::decrypt($idMinute);
        } catch (\Exception $e) {
            abort(404);
        }

        $minute = MeetingMinute::where('id', $idMinuteDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$minute) {
            abort(404);
        }

        $minute->delete();

        return redirect()->route('meeting.minute.index', ['id' => Crypt::encrypt($idMeetingDec)])
            ->with('message', 'Ata removida com sucesso.');
    }

    public function edit($idMeeting, $idMinute)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idMinuteDec = Crypt::decrypt($idMinute);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $minute = MeetingMinute::where('id', $idMinuteDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$minute) {
            abort(404);
        }

        $data = [
            'subtitle' => 'Editar Ata',
            'meeting' => $meeting,
            'minute' => $minute,
        ];

        return view('meeting_minute.edit', $data);
    }

    public function editSubmit(Request $request, $idMeeting, $idMinute)
    {
        try {
            $idMeetingDec = Crypt::decrypt($idMeeting);
            $idMinuteDec = Crypt::decrypt($idMinute);
        } catch (\Exception $e) {
            abort(404);
        }

        $meeting = Meeting::find($idMeetingDec);
        if (!$meeting) {
            abort(404);
        }

        $minute = MeetingMinute::where('id', $idMinuteDec)->where('id_meeting', $idMeetingDec)->first();
        if (!$minute) {
            abort(404);
        }

        $messages = [
            'content.required' => 'O conteúdo da ata é obrigatório.',
            'content.min' => 'O conteúdo da ata deve ter no mínimo 3 caracteres.',
        ];

        $validated = $request->validate([
            'content' => 'required|min:3',
        ], $messages);

        $minute->content = $validated['content'];
        $minute->save();

        return redirect()->route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Ata atualizada com sucesso.');
    }
}
