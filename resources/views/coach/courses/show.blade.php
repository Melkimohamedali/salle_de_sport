@extends('coach.app')
@section('content')
<h1>Détails du cours</h1>

<div class="card mb-3">
    <div class="card-body">
        <h3 class="card-title">{{ $course->title }}</h3>
        <p class="card-text"><strong>Description :</strong> {{ $course->description }}</p>
        <p class="card-text"><strong>Coach :</strong> {{ $course->coach->name ?? 'Inconnu' }}</p>
        <p class="card-text"><strong>Salle :</strong> {{ $course->salle->nom ?? 'Non définie' }}</p>
        <p class="card-text"><strong>Début :</strong> {{ $course->start_time }}</p>
        <p class="card-text"><strong>Fin :</strong> {{ $course->end_time }}</p>
        <p class="card-text"><strong>Capacité :</strong> {{ $course->capacite }}</p>
        <p class="card-text"><strong>Status :</strong> {{ ucfirst($course->status) }}</p>
    </div>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Retour à la liste</a>

@endsection