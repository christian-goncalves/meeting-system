<x-layouts.guest-layout subtitle="{{ empty($subtitle) ? '' : $subtitle }}">

    <div class="flex flex-col justify-center h-screen items-center">

        <div class="main-card w-full max-w-md">

            <div class="flex justify-center items-center mb-8">
                <img src="{{ asset('assets/images/favicon.png') }}" class="w-10 h-10 me-2" alt="Logo">
                <h3 class="text-3xl uppercase">{{ config('app.name') }}</h3>
            </div>

            <form action="{{ route('login.submit') }}" method="post" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="email" class="label">Email</label>
                    <input type="email" class="input w-full" id="email" name="email" placeholder="Email" value="{{ old('email') }}">
                    {!! showValidationError('email', $errors) !!}
                    {!! showServerError() !!}
                </div>

                <div class="mb-4">
                    <label for="password" class="label">Senha</label>
                    <input type="password" class="input w-full" id="password" name="password" placeholder="Senha">
                    {!! showValidationError('password', $errors) !!}
                </div>

                <div class="text-center">
                    <button type="submit" class="btn w-full">Entrar</button>
                </div>
            </form>

        </div>

    </div>

</x-layouts.guest-layout>
