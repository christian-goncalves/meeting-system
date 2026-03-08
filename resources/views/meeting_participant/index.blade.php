
@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>Reunião:</strong> {{ $meeting->title }}</p>

    <p>
        <a href="{{ route('meeting.participant.create', ['id' => Crypt::encrypt($meeting->id)]) }}">Adicionar participante</a>
        |
        <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para detalhes</a>
    </p>

    @if($participants->count() === 0)
        <p>Não existem participantes cadastrados para esta reunião.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Papel</th>
                    <th>Presença</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $p)
                    <tr>
                        <td>{{ $p->user->name ?? '-' }}</td>
                        <td>{{ $p->role }}</td>
                        <td>{{ $p->attendance }}</td>
                        <td>
                            <form method="POST" action="{{ route('meeting.participant.destroy.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'participantId' => Crypt::encrypt($p->id)]) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Remover participante?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
