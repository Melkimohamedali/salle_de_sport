@extends('user.app')

@section('content')
<div class="container-fluid mt-4 px-5">
    <h2 class="mb-4 border-bottom pb-2 text-primary">📘 Détails du cours : {{ $course->title }}</h2>

    <div class="row mb-3">
        <div class="col-md-6">
            <p><strong>Description :</strong> {{ $course->description }}</p>
            <p><strong>Capacité :</strong> {{ $course->capacite }}</p>
            <p><strong>Coach :</strong> {{ $course->coach->name ?? 'Non assigné' }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Heure de début :</strong> {{ $course->start_time }}</p>
            <p><strong>Heure de fin :</strong> {{ $course->end_time }}</p>
            <p><strong>Salle :</strong> {{ $course->salle->nom ?? 'Non définie' }}</p>
            <p><strong>Durée :</strong> 
                {{ \Carbon\Carbon::parse($course->start_time)->diffInMinutes(\Carbon\Carbon::parse($course->end_time)) }} minutes
            </p>
        </div>
    </div>
<!--
    @if ($course->participants_count < $course->capacite)
        <form method="POST" action="{{ route('courses.join', $course->id) }}">
            @csrf
            <button type="submit" class="btn btn-success btn-lg">✅ S'inscrire à ce cours</button>
        </form>
    @else
        <div class="alert alert-danger mt-3">
            ❌ Le cours est complet.
        </div>
    @endif-->
</div>
@endsection
