@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(isset($message))
        <p>{{ $message }}</p>
    @endif

    <p>
        <a href="{{ route('meeting.details', ['id' => $id]) }}">Ver detalhes da reuniao</a>
    </p>

    <p>
        <a href="{{ route('meeting.index') }}">Voltar para lista</a>
    </p>
@endsection
