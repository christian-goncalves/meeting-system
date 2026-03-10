@php
    if (!function_exists('showValidationError')) {
        function showValidationError($fieldName, $validationErrors)
        {
            if ($validationErrors->has($fieldName)) {
                return '<p style="color:#b00020;">' . e($validationErrors->first($fieldName)) . '</p>';
            }

            return '';
        }
    }

    if (!function_exists('showServerError')) {
        function showServerError()
        {
            if (session()->has('server_error')) {
                return '<p style="color:#b00020;">' . e(session('server_error')) . '</p>';
            }

            return '';
        }
    }
@endphp

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subtitle ?? 'Sistema' }}</title>
</head>
<body>
    @auth
        <p>
            <a href="{{ route('notification.index') }}">Notificacoes</a>
        </p>
        <form action="{{ route('logout.submit') }}" method="post">
            @csrf
            <button type="submit">Sair</button>
        </form>
    @endauth

    @yield('content')
</body>
</html>
