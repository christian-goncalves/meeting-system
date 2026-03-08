
@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>Reunião:</strong> {{ $meeting->title }}</p>

    <p>
        <a href="{{ route('meeting.agenda.create', ['id' => Crypt::encrypt($meeting->id)]) }}">Adicionar pauta</a>
        |
        <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para detalhes</a>
    </p>

    @if($agendas->count() === 0)
        <p>Não existem pautas cadastradas para esta reunião.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Ordem</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agendas as $a)
                    <tr>
                        <td>{{ $a->sort_order }}</td>
                        <td>{{ $a->title }}</td>
                        <td>{{ $a->description }}</td>
                        <td>
                            <form method="POST" action="{{ route('meeting.agenda.destroy.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'agendaId' => Crypt::encrypt($a->id)]) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Remover pauta?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
