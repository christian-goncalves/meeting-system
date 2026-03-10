<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingAttachment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class MeetingAttachmentController extends BaseController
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

        $attachments = MeetingAttachment::where('id_meeting', $meeting->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        $data = [
            'subtitle' => 'Anexos da Reuniao',
            'meeting' => $meeting,
            'attachments' => $attachments,
        ];

        return view('meeting_attachment.index', $data);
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

        $data = [
            'subtitle' => 'Adicionar Anexo',
            'meeting' => $meeting,
        ];

        return view('meeting_attachment.create', $data);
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
            'file.required' => 'O arquivo e obrigatorio.',
            'file.file' => 'O arquivo enviado e invalido.',
        ];

        $request->validate([
            'file' => 'required|file',
        ], $messages);

        if (!$request->hasFile('file')) {
            return redirect()->back()
                ->withInput()
                ->with('server_error', 'Nao foi possivel processar o upload do arquivo.');
        }

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $fileName = Str::uuid() . ($extension ? '.' . $extension : '');

        $relativeDirectory = 'uploads/meeting_attachments';
        $absoluteDirectory = public_path($relativeDirectory);
        if (!is_dir($absoluteDirectory)) {
            mkdir($absoluteDirectory, 0777, true);
        }

        $file->move($absoluteDirectory, $fileName);

        $attachment = new MeetingAttachment();
        $attachment->id_meeting = $meeting->id;
        $attachment->id_user = auth()->id();
        $attachment->file_name = $file->getClientOriginalName();
        $attachment->file_path = $relativeDirectory . '/' . $fileName;
        $attachment->save();

        return redirect()->route('meeting.attachment.index', ['id' => Crypt::encrypt($meeting->id)])
            ->with('message', 'Anexo enviado com sucesso.');
    }
}
