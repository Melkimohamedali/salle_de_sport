@extends('admin.app')
@section('content')

<h1>Liste des salles</h1>
<a href="{{ route('salles.create') }}" class="btn btn-primary mb-3">Ajouter</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Capacité</th>
            <th>État</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($salles as $salle)
        <tr>
            <td>{{ $salle->nom }}</td>
            <td>{{ $salle->capacite }}</td>
            <td>{{ $salle->etat }}</td>
            <td>—</td> <!-- Tu peux ajouter Modifier/Supprimer ici -->
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
