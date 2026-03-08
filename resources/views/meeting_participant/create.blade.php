
@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <p><strong>Reunião:</strong> {{ $meeting->title }}</p>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('meeting.participant.create.submit', ['id' => Crypt::encrypt($meeting->id)]) }}">
        @csrf

        <div>
            <label>Usuário</label>
            <select name="id_user">
                <option value="">-- selecione --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ old('id_user') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Papel</label>
            <select name="role">
                <option value="">-- selecione --</option>
                <option value="organizer" {{ old('role') == 'organizer' ? 'selected' : '' }}>Organizador</option>
                <option value="participant" {{ old('role') == 'participant' ? 'selected' : '' }}>Participante</option>
                <option value="guest" {{ old('role') == 'guest' ? 'selected' : '' }}>Convidado</option>
            </select>
        </div>

        <div>
            <label>Presença</label>
            <select name="attendance">
                <option value="">-- selecione --</option>
                <option value="present" {{ old('attendance') == 'present' ? 'selected' : '' }}>Presente</option>
                <option value="absent" {{ old('attendance') == 'absent' ? 'selected' : '' }}>Ausente</option>
            </select>
        </div>

        <div>
            <button type="submit">Adicionar participante</button>
            <a href="{{ route('meeting.participant.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
        </div>
    </form>

@endsection
