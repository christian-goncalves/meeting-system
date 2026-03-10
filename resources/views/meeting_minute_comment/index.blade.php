@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if(session()->has('message'))
        <p>{{ session('message') }}</p>
    @endif

    {!! showServerError() !!}

    <p><strong>Reuniao:</strong> {{ $meeting->title }}</p>
    <p><strong>Ata:</strong> {{ $minute->content }}</p>

    <p>
        <a href="{{ route('meeting.minute.index', ['id' => Crypt::encrypt($meeting->id)]) }}">Voltar para atas</a>
    </p>

    <form method="POST" action="{{ route('meeting.minute.comment.create.submit', ['meetingId' => Crypt::encrypt($meeting->id), 'minuteId' => Crypt::encrypt($minute->id)]) }}">
        @csrf

        <div>
            <label>Comentario</label>
            <textarea name="comment">{{ old('comment') }}</textarea>
            {!! showValidationError('comment', $errors) !!}
        </div>

        <button type="submit">Adicionar comentario</button>
    </form>

    @if($comments->count() === 0)
        <p>Nao existem comentarios para esta ata.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Autor</th>
                    <th>Comentario</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comments as $comment)
                    <tr>
                        <td>{{ $comment->user ? $comment->user->name : '-' }}</td>
                        <td>{{ $comment->comment }}</td>
                        <td>{{ $comment->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $comments->withQueryString()->links() }}
    @endif
@endsection
