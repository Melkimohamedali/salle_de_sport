@extends('admin.app')
@section('content')

<h1>Liste des spécialités</h1>
<a href="{{ route('specialites.create') }}" class="btn btn-primary">Ajouter</a>

<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 10px; border: 1px solid #ddd;">Nom</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($specialites as $s)
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $s->nom }}</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    <form action="#" method="POST" onsubmit="return confirm('Confirmer la suppression ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 3px;">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
