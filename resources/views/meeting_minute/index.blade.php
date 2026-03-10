<!-- meeting_minute index -->
@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>Reunião:</strong> {{ $meeting->title }}</p>

    @php($canCreateMinute = $minutes->count() === 0)

    <p>
        @if($canCreateMinute)
            <a href="{{ route('meeting.minute.create', ['id' => Crypt::encrypt($meeting->id)]) }}">Adicionar ata</a>
            |
        @endif
        <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para detalhes</a>
    </p>

    @if(!$canCreateMinute)
        <p>Regra de ata: esta reuniao permite apenas uma ata ativa.</p>
    @endif

    @if($minutes->count() === 0)
        <p>Não existem atas cadastradas para esta reunião.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Autor</th>
                    <th>Conteúdo</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($minutes as $m)
                    <tr>
                        <td>{{ $m->user ? $m->user->name : '—' }}</td>
                        <td>{{ $m->content }}</td>
                        <td>{{ $m->created_at }}</td>
                        <td>
                            <a href="{{ route('meeting.minute.edit', ['meetingId' => Crypt::encrypt($meeting->id), 'minuteId' => Crypt::encrypt($m->id)]) }}">Editar</a>
                            |
                            <a href="{{ route('meeting.minute.comment.index', ['meetingId' => Crypt::encrypt($meeting->id), 'minuteId' => Crypt::encrypt($m->id)]) }}">Comentarios</a>
                            <form method="POST" action="{{ route('meeting.minute.destroy.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'minuteId' => Crypt::encrypt($m->id)]) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Tem certeza que deseja remover este registro?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $minutes->withQueryString()->links() }}
    @endif
@endsection
