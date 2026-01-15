@extends('admin.app')
@section('content')
<form action="{{ route('specialites.store') }}" method="POST">
    @csrf

    <label for="nom">Nom de la spécialité</label>
    <input type="text" name="nom" id="nom" required>

    <button type="submit">Enregistrer</button>
</form>
@endsection  

