@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <p><strong>Reuniao:</strong> {{ $meeting->title }}</p>

    <form action="{{ route('meeting.attachment.create.submit', ['id' => Crypt::encrypt($meeting->id)]) }}" method="post" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="file">Arquivo</label>
            <input type="file" id="file" name="file">
            {!! showValidationError('file', $errors) !!}
        </div>

        <button type="submit">Enviar</button>
        <a href="{{ route('meeting.attachment.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Cancelar</a>
    </form>
@endsection
