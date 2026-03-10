@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <p>
        <button type="button" onclick="window.print()">Imprimir / Exportar</button>
        |
        <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para detalhes</a>
    </p>

    <h2>Dados da Reuniao</h2>
    <p><strong>ID:</strong> {{ $meeting->id }}</p>
    <p><strong>Organizacao:</strong> {{ $meeting->organization ? $meeting->organization->name : '-' }}</p>
    <p><strong>Titulo:</strong> {{ $meeting->title }}</p>
    <p><strong>Descricao:</strong> {{ $meeting->description }}</p>
    <p><strong>Data:</strong> {{ $meeting->meeting_date }}</p>
    <p><strong>Local:</strong> {{ $meeting->location }}</p>
    <p><strong>Status:</strong> {{ $meeting->status }}</p>

    <h2>Participantes</h2>
    @if($participants->count() === 0)
        <p>Nao existem participantes cadastrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Papel</th>
                    <th>Presenca</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $participant)
                    <tr>
                        <td>{{ $participant->user ? $participant->user->name : '-' }}</td>
                        <td>{{ $participant->role }}</td>
                        <td>{{ $participant->attendance }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Pauta</h2>
    @if($agendas->count() === 0)
        <p>Nao existem pautas cadastradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Ordem</th>
                    <th>Titulo</th>
                    <th>Descricao</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agendas as $agenda)
                    <tr>
                        <td>{{ $agenda->sort_order }}</td>
                        <td>{{ $agenda->title }}</td>
                        <td>{{ $agenda->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Ata</h2>
    @if($minutes->count() === 0)
        <p>Nao existem atas cadastradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Autor</th>
                    <th>Conteudo</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($minutes as $minute)
                    <tr>
                        <td>{{ $minute->user ? $minute->user->name : '-' }}</td>
                        <td>{{ $minute->content }}</td>
                        <td>{{ $minute->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Acoes</h2>
    @if($actions->count() === 0)
        <p>Nao existem acoes cadastradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Responsavel</th>
                    <th>Titulo</th>
                    <th>Descricao</th>
                    <th>Vencimento</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actions as $action)
                    <tr>
                        <td>{{ $action->user ? $action->user->name : '-' }}</td>
                        <td>{{ $action->title }}</td>
                        <td>{{ $action->description }}</td>
                        <td>{{ $action->due_date }}</td>
                        <td>{{ $action->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
