@extends('admin.app')
@section('content')



<form action="{{ route('admin.coach.store') }}" method="POST">

    @csrf

    <!-- autres champs -->

    <div class="mb-3">
        <label for="name" class="form-label">Nom :</label>
        <input type="text" name="name" id="name" class="form-control"  required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email :</label>
        <input type="email" name="email" id="email" class="form-control"  required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe :</label>
        <input type="password" name="password" id="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirmer le mot de passe :</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
    </div>
    


    <label for="specialite_id" class="form-label">Spécialité</label>
    <select name="specialite_id" id="specialite_id" class="form-control">
        @foreach($specialites as $specialite)
            <option value="{{ $specialite->id }}">{{ $specialite->nom }}</option>
        @endforeach
    </select><br>

    <button type="submit" class="btn btn-success">Créer</button>
</form>
@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@endsection



