@extends('user.app')
@section('content')
@if($subscription)
<p><strong>Offre :</strong> {{ $subscription->offer->title }}</p>
<p><strong>Début :</strong> {{ $subscription->start_date }}</p>
<p><strong>Fin :</strong> {{ $subscription->end_date }}</p>
<p><strong>Statut :</strong> {{ $subscription->isActive() ? 'Actif' : 'Expiré' }}</p>
@else
<p>Aucun abonnement actif.</p>
@endif
@endsection