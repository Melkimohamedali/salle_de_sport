@extends('admin.app')

@section('content')
<div class="container mt-4">
    <h2>Détails du cours</h2>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Titre :</strong> {{ $course->id }}</p>
            <p><strong>Titre :</strong> {{ $course->title }}</p>
            <p><strong>Coach :</strong> {{ $course->coach->name }}</p>
            <p><strong>Salle :</strong> {{ $course->salle->nom }}</p>
            <p><strong>Date :</strong> {{ $course->date }}</p>
            <p><strong>Heure :</strong> {{ $course->heure }}</p>
            <p><strong>Statut :</strong> {{ ucfirst($course->status) }}</p>

         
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
          
        </div>
    </div>

    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
</div>


 
<script>
    function sendMessage(form, status) {
        const message = prompt("Veuillez entrer un message pour le coach :");

        if (message === null || message.trim() === '') {
            alert("Le message est requis.");
            return false;
        }

        form.querySelector('input[name="message"]').value = message;
        return true; // permet la soumission du formulaire
    }
</script>
 


@endsection
