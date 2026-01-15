@extends('admin.app')
@section('content')
<h1>Créer une salle</h1>
<form method="POST" action="{{ route('salles.store') }}">
    @csrf


    <div class="mb-3">
    <label for="nom" class="form-label">etat :</label>
    <input name="nom" placeholder="Nom" class="form-control" required>
</div>

    <div class="mb-3">
    <label for="Capacité" class="form-label">Capacité :</label>
    <input name="capacite" placeholder="Capacité" type="number" class="form-control" required>
</div>

    <div class="mb-3">
    <label for="description" class="form-label">description :</label>
    <textarea name="description" placeholder="Description" class="form-control"></textarea>
</div>

    <div class="mb-3">
    <label for="etat" class="form-label">etat :</label>
    <select name="etat" class="form-control">
        <option value="ouverte">Ouverte</option>
        <option value="maintenance">Maintenance</option>
        <option value="fermee">Fermée</option>
    </select>
    </div>


    <button type="submit" class="btn btn-success">Créer</button>
</form>
@endsection  
