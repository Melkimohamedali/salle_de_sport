@extends('admin.app')

@section('content')
    <h2>Créer une offre d'abonnement</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.subscription_offers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Titre de l'offre</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Durée (en mois)</label>
            <input type="number" name="duration" class="form-control" required min="1">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Prix (en DH)</label>
            <input type="number" name="price" class="form-control" required step="0.01">
        </div>

        <button type="submit" class="btn btn-success">Créer l'offre</button>
    </form>
@endsection
