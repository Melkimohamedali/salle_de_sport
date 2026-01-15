@extends('admin.app')
@section('content')

<h1>Liste des équipements</h1>
<a href="{{ route('equipements.create') }}" class="btn btn-primary mb-3">Ajouter un équipement</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nom</th>
            <th>État</th>
            <th>Nombre</th>
            <th>Image</th>
        </tr>
    </thead>
    <tbody>
        @foreach($equipements as $e)
            <tr>
                <td>{{ $e->nom }}</td>
                <td>{{ $e->etat }}</td>
                <td>{{ $e->nombre_equipements }}</td>
                <td>
                    @if($e->image)
                        <img src="{{ asset($e->image) }}" alt="{{ $e->nom }}" style="width: 100px; height: auto;">
                    @else
                        Aucune image
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection

 
