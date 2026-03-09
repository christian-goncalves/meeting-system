@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <form action="{{ route('login.submit') }}" method="post">
        @csrf

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            {!! showValidationError('email', $errors) !!}
        </div>

        <div>
            <label for="password">Senha</label>
            <input type="password" id="password" name="password">
            {!! showValidationError('password', $errors) !!}
        </div>

        <button type="submit">Entrar</button>
    </form>
@endsection
