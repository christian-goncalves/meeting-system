@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(isset($message))
        <p>{{ $message }}</p>
    @endif

    <p>
        <a href="{{ route('organization.details', ['id' => $id]) }}">Ver detalhes da organizacao</a>
    </p>

    <p>
        <a href="{{ route('organization.index') }}">Voltar para lista</a>
    </p>
@endsection
