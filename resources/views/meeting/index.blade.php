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
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
