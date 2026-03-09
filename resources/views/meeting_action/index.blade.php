<!-- meeting_action index -->
@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>Reunião:</strong> {{ $meeting->title }}</p>

    <p>
        <a href="{{ route('meeting.action.create', ['id' => Crypt::encrypt($meeting->id)]) }}">Adicionar ação</a>
        |
        <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para detalhes</a>
    </p>

    <form method="GET">
        <label>Status: <input type="text" name="status" value="{{ request('status') }}"></label>
        <label>Vencimento: <input type="date" name="due_date" value="{{ request('due_date') }}"></label>
        <label>Responsável (ID): <input type="text" name="id_user" value="{{ request('id_user') }}"></label>
        <button type="submit">Filtrar</button>
    </form>

    @if($actions->count() === 0)
        <p>Não existem ações cadastradas para esta reunião.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Responsável</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Vencimento</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actions as $a)
                    @php($isOverdue = strtotime($a->due_date) < time() && $a->status !== 'completed')
                    <tr>
                        <td>{{ $a->user ? $a->user->name : '—' }}</td>
                        <td>{{ $a->title }}</td>
                        <td>{{ $a->description }}</td>
                        <td>{{ $a->due_date }}</td>
                        <td>
                            {{ $a->status }}
                            @if($isOverdue)
                                <strong>(Vencida)</strong>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('meeting.action.edit', ['meetingId' => Crypt::encrypt($meeting->id), 'actionId' => Crypt::encrypt($a->id)]) }}">Editar</a>
                            <form method="POST" action="{{ route('meeting.action.destroy.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'actionId' => Crypt::encrypt($a->id)]) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Tem certeza que deseja remover este registro?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $actions->withQueryString()->links() }}
    @endif
@endsection
