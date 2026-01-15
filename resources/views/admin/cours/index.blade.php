@extends('admin.app')
@section('content')

<div class="container">
    <h1>Validation des cours</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Coach</th>
                <th>Salle</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
                <tr>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->coach->name ?? 'Inconnu' }}</td> 
                    <td>{{ $course->salle->nom ?? 'Non défini' }}</td>
                    <td>{{ $course->start_time }}</td>
                    <td>{{ $course->end_time }}</td>
                    <td>{{ $course->status}}</td>
                    <td>
                        <a href="{{ route('admin.cours.show', ['id' => $course->id]) }}" class="btn btn-secondary">
                            Voir
                        </a>
                    </td>
                    
                    <td>
                        <form action="{{ route('admin.courses.status', $course->id) }}" method="POST" class="d-inline-block" onsubmit="return sendMessage(this, 'accepted')">
                            @csrf
                            <input type="hidden" name="status" value="accepted">
                            <input type="hidden" name="message">
                            <button class="btn btn-success btn-sm">Accepter</button>
                        </form>
    
                        <form action="{{ route('admin.courses.status', $course->id) }}" method="POST" class="d-inline-block" onsubmit="return sendMessage(this, 'rejected')">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="message">
                            <button class="btn btn-danger btn-sm">Refuser</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    
    <script>
        function sendMessage(form, status) {
            const reason = prompt("Entrez un message de " + (status === 'accepted' ? 'validation' : 'refus') + " :");
            if (!reason) return false;
            form.querySelector('input[name="message"]').value = reason;
            return true;
        }
    </script>
    
    @endsection