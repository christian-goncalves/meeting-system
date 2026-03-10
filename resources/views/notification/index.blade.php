@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    @if($notifications->count() === 0)
        <p>Nao existem notificacoes.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Titulo</th>
                    <th>Mensagem</th>
                    <th>Lida</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notifications as $notification)
                    <tr>
                        <td>{{ $notification->title }}</td>
                        <td>{{ $notification->message }}</td>
                        <td>{{ $notification->is_read ? 'Sim' : 'Nao' }}</td>
                        <td>{{ $notification->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $notifications->withQueryString()->links() }}
    @endif
@endsection
