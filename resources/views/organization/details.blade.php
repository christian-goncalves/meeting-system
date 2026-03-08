@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <p><strong>ID:</strong> {{ $organization->id }}</p>
    <p><strong>Nome:</strong> {{ $organization->name }}</p>
    <p><strong>Slug:</strong> {{ $organization->slug }}</p>

    <p>
        <a href="{{ route('organization.index') }}">Voltar para lista</a>
    </p>
@endsection
