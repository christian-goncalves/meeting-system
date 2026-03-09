@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p>
        <a href="{{ route('meeting.create') }}">Nova Reuniao</a>
    </p>

    <form method="GET">
        <label>Título: <input type="text" name="title" value="{{ request('title') }}"></label>
        <label>Status: <input type="text" name="status" value="{{ request('status') }}"></label>
        <label>Data: <input type="date" name="meeting_date" value="{{ request('meeting_date') }}"></label>
        <label>ID Organização: <input type="text" name="id_organization" value="{{ request('id_organization') }}"></label>
        <button type="submit">Buscar</button>
    </form>

    @if($meetings->count() === 0)
        <p>Nao existem reunioes cadastradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Titulo</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Acoes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($meetings as $meeting)
                    <tr>
                        <td>{{ $meeting->title }}</td>
                        <td>{{ $meeting->meeting_date }}</td>
                        <td>{{ $meeting->status }}</td>
                        <td>
                            <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Detalhes</a>
                            |
                            <a href="{{ route('meeting.edit', ['id' => Crypt::encrypt($meeting->id)]) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $meetings->withQueryString()->links() }}
    @endif
@endsection
