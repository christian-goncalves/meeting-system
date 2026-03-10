@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>ID:</strong> {{ $meeting->id }}</p>
    <p><strong>Organizacao:</strong> {{ $meeting->organization->name ?? '-' }}</p>
    <p><strong>Titulo:</strong> {{ $meeting->title }}</p>
    <p><strong>Descricao:</strong> {{ $meeting->description }}</p>
    <p><strong>Data:</strong> {{ $meeting->meeting_date }}</p>
    <p><strong>Local:</strong> {{ $meeting->location }}</p>
    <p><strong>Status:</strong> {{ $meeting->status }}</p>

    <p>
        @if($meeting->status === 'scheduled')
            <form action="{{ route('meeting.start.submit', ['id' => Crypt::encrypt($meeting->id)]) }}" method="post">
                @csrf
                <button type="submit">Iniciar Reuniao</button>
            </form>
        @endif

        @if($meeting->status === 'in_progress')
            <form action="{{ route('meeting.finish.submit', ['id' => Crypt::encrypt($meeting->id)]) }}" method="post">
                @csrf
                <button type="submit">Encerrar Reuniao</button>
            </form>
        @endif
    </p>

    <p>
        <a href="{{ route('meeting.index') }}">Voltar para lista</a>
    </p>

    <p>
        <strong>Navegação do Módulo:</strong>
        <br />
        <a href="{{ route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Participantes</a>
        |
        <a href="{{ route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Pauta</a>
        |
        <a href="{{ route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Ata</a>
        |
        <a href="{{ route('meeting.action.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Ações</a>
        |
        <a href="{{ route('meeting.attachment.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Anexos</a>
        |
        <a href="{{ route('meeting.export', ['id' => Crypt::encrypt($meeting->id)]) }}">Exportar</a>
    </p>

    <h2>Indicadores</h2>
    <ul>
        <li>Total de participantes: {{ $totalParticipants ?? 0 }}</li>
        <li>Total de pautas: {{ $totalAgendas ?? 0 }}</li>
        <li>Total de atas: {{ $totalMinutes ?? 0 }}</li>
        <li>Total de ações: {{ $totalActions ?? 0 }}</li>
        <li>Ações pendentes: {{ $actionsPending ?? 0 }}</li>
        <li>Ações concluídas: {{ $actionsCompleted ?? 0 }}</li>
    </ul>
@endsection
