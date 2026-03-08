<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Routing\Controller as BaseController;

class MeetingActionController extends BaseController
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

        $actions = MeetingAction::where('id_meeting', $meeting->id)->with('user')->orderBy('due_date', 'asc')->get();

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

        $data = [
            'subtitle' => 'Adicionar Ação',
            'meeting' => $meeting,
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
            'title' => 'required|min:3|max:150',
            'description' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed',
        ], $messages);

        $action = new MeetingAction();
        $action->id_meeting = $meeting->id;

        $user = auth()->user();
        $action->id_user = $user ? $user->id : 1; // fallback temporário para testes locais
        $action->title = $validated['title'];
        $action->description = $validated['description'];
        $action->due_date = $validated['due_date'];
        $action->status = $validated['status'];
        $action->save();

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

        return redirect()->route('meeting.action.index', ['id' => Crypt::encrypt($idMeetingDec)])
            ->with('message', 'Ação removida com sucesso.');
    }
}
