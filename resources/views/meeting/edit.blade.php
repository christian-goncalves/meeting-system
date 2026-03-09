@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>
    @php($meetingDateValue = old('meeting_date', date('Y-m-d\TH:i', strtotime($meeting->meeting_date))))

    {!! showServerError() !!}

    <form action="{{ route('meeting.edit.submit', ['id' => Crypt::encrypt($meeting->id)]) }}" method="post">
        @csrf

        <div>
            <label for="id_organization">Organizacao</label>
            <select id="id_organization" name="id_organization">
                <option value="">Selecione</option>
                @foreach($organizations as $organization)
                    <option value="{{ $organization->id }}" @selected(old('id_organization', $meeting->id_organization) == $organization->id)>
                        {{ $organization->name }}
                    </option>
                @endforeach
            </select>
            {!! showValidationError('id_organization', $errors) !!}
        </div>

        <div>
            <label for="title">Titulo</label>
            <input type="text" id="title" name="title" value="{{ old('title', $meeting->title) }}">
            {!! showValidationError('title', $errors) !!}
        </div>

        <div>
            <label for="description">Descricao</label>
            <textarea id="description" name="description">{{ old('description', $meeting->description) }}</textarea>
            {!! showValidationError('description', $errors) !!}
        </div>

        <div>
            <label for="meeting_date">Data da Reuniao</label>
            <input type="datetime-local" id="meeting_date" name="meeting_date" value="{{ $meetingDateValue }}">
            {!! showValidationError('meeting_date', $errors) !!}
        </div>

        <div>
            <label for="location">Local</label>
            <input type="text" id="location" name="location" value="{{ old('location', $meeting->location) }}">
            {!! showValidationError('location', $errors) !!}
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Selecione</option>
                <option value="scheduled" @selected(old('status', $meeting->status) === 'scheduled')>Agendada</option>
                <option value="in_progress" @selected(old('status', $meeting->status) === 'in_progress')>Em andamento</option>
                <option value="finished" @selected(old('status', $meeting->status) === 'finished')>Finalizada</option>
                <option value="cancelled" @selected(old('status', $meeting->status) === 'cancelled')>Cancelada</option>
            </select>
            {!! showValidationError('status', $errors) !!}
        </div>

        <button type="submit">Salvar</button>
    </form>
@endsection
