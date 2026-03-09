@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <p><strong>Reunião:</strong> {{ $meeting->title }}</p>
    <p><strong>Usuário:</strong> {{ $participant->user ? $participant->user->name : '-' }}</p>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('meeting.participant.edit.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'participantId' => Crypt::encrypt($participant->id)]) }}">
        @csrf

        <div>
            <label>Papel</label>
            <select name="role">
                <option value="">-- selecione --</option>
                <option value="organizer" {{ old('role', $participant->role) == 'organizer' ? 'selected' : '' }}>Organizador</option>
                <option value="participant" {{ old('role', $participant->role) == 'participant' ? 'selected' : '' }}>Participante</option>
                <option value="guest" {{ old('role', $participant->role) == 'guest' ? 'selected' : '' }}>Convidado</option>
            </select>
        </div>

        <div>
            <button type="submit">Salvar</button>
            <a href="{{ route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
        </div>
    </form>
@endsection
