@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p>
        <a href="{{ route('organization.create') }}">Nova Organizacao</a>
    </p>

    @if($organizations->count() === 0)
        <p>Nao existem organizacoes cadastradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Slug</th>
                    <th>Acoes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($organizations as $organization)
                    <tr>
                        <td>{{ $organization->name }}</td>
                        <td>{{ $organization->slug }}</td>
                        <td>
                            <a href="{{ route('organization.details', ['id' => Crypt::encrypt($organization->id)]) }}">Detalhes</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
