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

    <form method="POST" action="{{ route('meeting.agenda.edit.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'agendaId' => Crypt::encrypt($agenda->id)]) }}">
        @csrf

        <div>
            <label>Título</label>
            <input type="text" name="title" value="{{ old('title', $agenda->title) }}" />
        </div>

        <div>
            <label>Descrição</label>
            <textarea name="description">{{ old('description', $agenda->description) }}</textarea>
        </div>

        <div>
            <label>Ordem</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $agenda->sort_order) }}" />
        </div>

        <div>
            <button type="submit">Salvar</button>
            <a href="{{ route('meeting.agenda.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
        </div>
    </form>
@endsection
