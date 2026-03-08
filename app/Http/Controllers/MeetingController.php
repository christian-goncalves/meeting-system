<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Crypt;

class MeetingController extends BaseController
{
    public function index()
    {
        $data = [
            'subtitle' => 'Reunioes',
            'meetings' => Meeting::with(['organization'])->orderBy('meeting_date', 'desc')->get(),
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

        $meeting = new Meeting();
        $meeting->id_organization = $request->id_organization;
        $meeting->title = $request->title;
        $meeting->description = $request->description;
        $meeting->meeting_date = $request->meeting_date;
        $meeting->location = $request->location;
        $meeting->status = $request->status;

        $user = auth()->user();
        $meeting->id_created_by = $user ? $user->id : 1; // fallback temporário para testes locais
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

        $data = [
            'subtitle' => 'Detalhes da Reuniao',
            'meeting' => $meeting,
        ];

        return view('meeting.details', $data);
    }
}
