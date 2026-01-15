@extends('admin.app')
@section('content')

    <h1>Liste des Coachs</h1>

    <a href="{{ route('admin.coach.create') }}  " class="btn btn-primary mb-3" >Ajouter</a>

    
        <table class="table table-bordered table-striped ">
            <thead>
                <tr>
                    <th>Nom&Prenom</th>
                    <th>Email</th> 
                    <th>specialite</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($coachs as $caoch)
                    <tr>
                        <td>{{ $caoch->name }}</td>
                        <td>{{ $caoch->email }}</td>
                        <td>{{ $caoch->specialite->nom ?? 'Non spécifiée' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
         
        
    

    
    @endsection    

