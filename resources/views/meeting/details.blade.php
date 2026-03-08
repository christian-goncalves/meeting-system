@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <p><strong>ID:</strong> {{ $meeting->id }}</p>
    <p><strong>Organizacao:</strong> {{ $meeting->organization->name ?? '-' }}</p>
    <p><strong>Titulo:</strong> {{ $meeting->title }}</p>
    <p><strong>Descricao:</strong> {{ $meeting->description }}</p>
    <p><strong>Data:</strong> {{ $meeting->meeting_date }}</p>
    <p><strong>Local:</strong> {{ $meeting->location }}</p>
    <p><strong>Status:</strong> {{ $meeting->status }}</p>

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
    </p>
@endsection
