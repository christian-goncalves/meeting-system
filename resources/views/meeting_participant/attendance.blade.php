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

    <form method="POST" action="{{ route('meeting.participant.attendance.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'participantId' => Crypt::encrypt($participant->id)]) }}">
        @csrf

        <div>
            <label>Presença</label>
            <select name="attendance">
                <option value="">-- selecione --</option>
                <option value="present" {{ old('attendance', $participant->attendance) == 'present' ? 'selected' : '' }}>Presente</option>
                <option value="absent" {{ old('attendance', $participant->attendance) == 'absent' ? 'selected' : '' }}>Ausente</option>
            </select>
        </div>

        <div>
            <button type="submit">Salvar presença</button>
            <a href="{{ route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
        </div>
    </form>
@endsection
