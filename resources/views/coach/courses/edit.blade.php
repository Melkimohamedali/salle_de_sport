@extends('coach.app') {{-- Adapté selon votre layout --}}
@section('content')

<div class="container mt-4">
    <h2>Modifier le cours</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="title">Titre</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $course->title) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea name="description" class="form-control" required>{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label for="salle_id">Salle</label>
            <select name="salle_id" class="form-control" required>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}" {{ $course->salle_id == $salle->id ? 'selected' : '' }}>
                        {{ $salle->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="start_time">Heure de début</label>
            <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', $course->start_time) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="end_time">Heure de fin</label>
            <input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time', $course->end_time) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="capacite">Capacité</label>
            <input type="number" name="capacite" class="form-control" value="{{ old('capacite', $course->capacite) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>

@endsection
