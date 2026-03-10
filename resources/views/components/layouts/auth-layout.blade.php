<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }} {!! empty($subtitle) ? '' : ' &vellip; ' . $subtitle !!}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/png">

    {{-- load resources | fontawesome 6.x --}}
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">


    {{-- datatables --}}
    <link rel="stylesheet" href="{{ asset('assets/datatables/datatables.min.css') }}">
    <script src="{{ asset('assets/datatables/datatables.min.js') }}"></script>


    {{-- css --}}
    @vite('resources/css/app.css')
</head>
<body class="bg-zinc-200">


    {{-- user top bar --}}
    <x-layouts.user_top_bar />


    {{-- main horizonal menu --}}
    <x-layouts.main_menu />

    
    {{-- main content --}}
    <div class="p-8">
        {{ $slot }}
    </div>

</body>
</html>
