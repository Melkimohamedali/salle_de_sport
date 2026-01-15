@extends('coach.app')
@section('content')


    <h2>Ajouter un cours</h2>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" required></textarea>
        </div>
        <div class="mb-3">
            <label for="salle_id" class="form-label">Salle</label>
            <select class="form-control" id="salle_id" name="salle_id" required>
                @foreach($salles as $s)
                    <option value="{{ $s->id }}">{{ $s->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="start_time" class="form-label">Date et Heure de début</label>
            <input type="datetime-local" class="form-control" id="start_time" name="start_time" required>
        </div>
        <div class="mb-3">
            <label for="end_time" class="form-label">Date et Heure de fin</label>
            <input type="datetime-local" class="form-control" id="end_time" name="end_time" required>
        </div>
        <div class="mb-3">
            <label for="capacite" class="form-label">capacite</label>
            <input type="number" class="form-control" id="capacite" name="capacite" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Créer le cours</button>
    </form>
@endsection
