<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingMinute;
use App\Models\MeetingMinuteComment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Crypt;

class MeetingMinuteCommentController extends BaseController
{
    public function index($meetingId, $minuteId)
    {
        try {
            $idMeetingDec = Crypt::decrypt($meetingId);
            $idMinuteDec = Crypt::decrypt($minuteId);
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

        $comments = MeetingMinuteComment::where('id_meeting_minute', $minute->id)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->paginate(5);

        $data = [
            'subtitle' => 'Comentarios da Ata',
            'meeting' => $meeting,
            'minute' => $minute,
            'comments' => $comments,
        ];

        return view('meeting_minute_comment.index', $data);
    }

    public function createSubmit(Request $request, $meetingId, $minuteId)
    {
        try {
            $idMeetingDec = Crypt::decrypt($meetingId);
            $idMinuteDec = Crypt::decrypt($minuteId);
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
            'comment.required' => 'O comentario e obrigatorio.',
            'comment.min' => 'O comentario deve ter no minimo 3 caracteres.',
        ];

        $validated = $request->validate([
            'comment' => 'required|min:3',
        ], $messages);

        $comment = new MeetingMinuteComment();
        $comment->id_meeting_minute = $minute->id;
        $comment->id_user = auth()->id();
        $comment->comment = $validated['comment'];
        $comment->save();

        return redirect()->route('meeting.minute.comment.index', [
                'meetingId' => Crypt::encrypt($meeting->id),
                'minuteId' => Crypt::encrypt($minute->id),
            ])->with('message', 'Comentario adicionado com sucesso.');
    }
}
