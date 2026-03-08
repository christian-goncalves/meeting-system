@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <form action="{{ route('organization.create.submit') }}" method="post">
        @csrf

        <div>
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            {!! showValidationError('name', $errors) !!}
        </div>

        <div>
            <label for="slug">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug') }}">
            {!! showValidationError('slug', $errors) !!}
        </div>

        <button type="submit">Salvar</button>
    </form>
@endsection
