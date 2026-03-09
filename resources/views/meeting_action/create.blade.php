<!-- meeting_action create -->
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

    <form method="POST" action="{{ route('meeting.action.create.submit', ['id' => Crypt::encrypt($meeting->id)]) }}">
        @csrf

        <div>
            <label>Responsável</label>
            <select name="id_user">
                <option value="">-- selecione --</option>
                @foreach($participants as $participant)
                    <option value="{{ $participant->id_user }}" {{ old('id_user') == $participant->id_user ? 'selected' : '' }}>
                        {{ $participant->user ? $participant->user->name : '-' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Título</label>
            <input type="text" name="title" value="{{ old('title') }}" />
        </div>

        <div>
            <label>Descrição</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label>Data de vencimento</label>
            <input type="datetime-local" name="due_date" value="{{ old('due_date') }}" />
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pendente</option>
                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>Em andamento</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Concluído</option>
            </select>
        </div>

        <div>
            <button type="submit">Adicionar ação</button>
            <a href="{{ route('meeting.action.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
        </div>
    </form>

@endsection
