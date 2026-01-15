@extends('admin.app')

@section('content')
    <h2>Offres d'abonnement</h2>

    <a href="{{ route('admin.subscription_offers.create') }}" class="btn btn-primary mb-3">Créer une nouvelle offre</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Intitulé</th>
                <th>Durée (mois)</th>
                <th>Prix (DH)</th>
                <th>Créé le</th>
            </tr>
        </thead>
        <tbody>
            @foreach($offers as $offer)
                <tr>
                    <td>{{ $offer->title }}</td>
                    <td>{{ $offer->duration }}</td>
                    <td>{{ $offer->price }}</td>
                    <td>{{ $offer->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
