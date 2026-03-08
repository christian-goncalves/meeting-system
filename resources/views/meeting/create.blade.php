@extends('auth-layout')

@section('content')
    <h1>{{ $subtitle }}</h1>

    {!! showServerError() !!}

    <form action="{{ route('meeting.create.submit') }}" method="post">
        @csrf

        <div>
            <label for="id_organization">Organizacao</label>
            <select id="id_organization" name="id_organization">
                <option value="">Selecione</option>
                @foreach($organizations as $organization)
                    <option value="{{ $organization->id }}" @selected(old('id_organization') == $organization->id)>
                        {{ $organization->name }}
                    </option>
                @endforeach
            </select>
            {!! showValidationError('id_organization', $errors) !!}
        </div>

        <div>
            <label for="title">Titulo</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
            {!! showValidationError('title', $errors) !!}
        </div>

        <div>
            <label for="description">Descricao</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
            {!! showValidationError('description', $errors) !!}
        </div>

        <div>
            <label for="meeting_date">Data da Reuniao</label>
            <input type="datetime-local" id="meeting_date" name="meeting_date" value="{{ old('meeting_date') }}">
            {!! showValidationError('meeting_date', $errors) !!}
        </div>

        <div>
            <label for="location">Local</label>
            <input type="text" id="location" name="location" value="{{ old('location') }}">
            {!! showValidationError('location', $errors) !!}
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Selecione</option>
                <option value="scheduled" @selected(old('status') === 'scheduled')>Agendada</option>
                <option value="in_progress" @selected(old('status') === 'in_progress')>Em andamento</option>
                <option value="finished" @selected(old('status') === 'finished')>Finalizada</option>
                <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelada</option>
            </select>
            {!! showValidationError('status', $errors) !!}
        </div>

        <button type="submit">Salvar</button>
    </form>
@endsection
