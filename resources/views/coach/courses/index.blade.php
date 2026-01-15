@extends('coach.app')
@section('content')

<h2>Liste des cours</h2>

<table class="table">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Salle</th>
            <th>Heure de début</th>
            <th>Heure de fin</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>{{ $course->salle ? $course->salle->nom : 'Salle non assignée' }}</td>

                <td>{{ $course->start_time }}</td>
                <td>{{ $course->end_time }}</td>
                <td>{{ $course->status }}</td>
                <td>
 
                    <a href="{{ route('coach.courses.show', $course->id) }}" class="btn btn-primary btn-sm">
                        Voir le cours
                    </a>

                    <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Modifier</a>

                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline-block;" 
                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>

            </tr>
        @endforeach
    </tbody>
</table>


 

       
    </div>
 



@endsection
