@extends('user.app')
@section('content')


<form action="{{ route('user.subscription.store') }}" method="POST">
    @csrf

    @php
        $selectedOffer = $offers->firstWhere('id', $selectedOfferId);
    @endphp

    <div class="mb-3">
        <label>Offre choisie :</label>
        <input type="text" class="form-control" 
               value="{{ $selectedOffer->title }} - {{ $selectedOffer->duration }} mois - {{ $selectedOffer->price }} DT" 
               disabled>
        <input type="hidden" name="offer_id" value="{{ $selectedOffer->id }}">
    </div>

    <div class="mb-3">
        <label>Date de début :</label>
        <input type="date" name="start_date" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Souscrire</button>
</form>
@endsection
