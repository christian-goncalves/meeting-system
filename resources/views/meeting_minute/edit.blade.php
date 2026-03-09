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

    <form method="POST" action="{{ route('meeting.minute.edit.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'minuteId' => Crypt::encrypt($minute->id)]) }}">
        @csrf

        <div>
            <label>Conteúdo</label>
            <textarea name="content">{{ old('content', $minute->content) }}</textarea>
        </div>

        <div>
            <button type="submit">Salvar</button>
            <a href="{{ route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
        </div>
    </form>
@endsection
