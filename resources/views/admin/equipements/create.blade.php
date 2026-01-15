@extends('admin.app')
@section('content')
<h1>Ajouter un équipement</h1>
<form action="{{ route('equipements.store') }}" method="POST" enctype="multipart/form-data">
    @csrf


    <div class="mb-3">
    <label for="name" class="form-label">Nom :</label>
    <input type="text" name="nom" placeholder="Nom de l'équipement" class="form-control"  required>
     </div>



     <div class="mb-3">
    <label for="etat" class="form-label">etat :</label>
    <select name="etat" class="form-control">
        <option value="Disponible">Disponible</option>
        <option value="En maintenance">En maintenance</option>
    </select>
    </div>


    
    <div class="mb-3">
        <label for="etat" class="form-label">etat :</label>
     <input type="number" name="nombre_equipements" placeholder="Nom de l'équipement"  class="form-control"required>
    </div>


    <div class="mb-3" >
        <label for="image" class="form-label" >Image :</label>
        <input type="file" name="image" id="image">
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
</form>
@endsection
