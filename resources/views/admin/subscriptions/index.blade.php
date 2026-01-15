@extends('admin.app')

@section('content')
    <h1>Tableau des abonnements</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Offre</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subscriptions as $s)
                <tr>
                    <td>{{ $s->user->name }}</td>
                    <td>{{ $s->subscriptionOffer->title }} ({{ $s->subscriptionOffer->duration }} mois)</td>
                    <td>{{ $s->start_date }}</td>
                    <td>{{ $s->end_date }}</td>
                    <td>
                        @if (now()->lt($s->end_date))
                            ✅ Actif
                        @else
                            ❌ Expiré
                        @endif
                    </td>
                    
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
