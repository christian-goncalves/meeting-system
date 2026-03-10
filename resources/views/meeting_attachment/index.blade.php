@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>Reuniao:</strong> {{ $meeting->title }}</p>

    <p>
        <a href="{{ route('meeting.attachment.create', ['id' => Crypt::encrypt($meeting->id)]) }}">Adicionar anexo</a>
        |
        <a href="{{ route('meeting.details', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para detalhes</a>
    </p>

    @if($attachments->count() === 0)
        <p>Nao existem anexos para esta reuniao.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Arquivo</th>
                    <th>Enviado por</th>
                    <th>Data</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attachments as $attachment)
                    <tr>
                        <td>{{ $attachment->file_name }}</td>
                        <td>{{ $attachment->user ? $attachment->user->name : '-' }}</td>
                        <td>{{ $attachment->created_at }}</td>
                        <td><a href="{{ asset($attachment->file_path) }}" target="_blank">Abrir</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $attachments->withQueryString()->links() }}
    @endif
@endsection
