@extends('user.app')
@section('content')
    <h2>Mon abonnement</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif





    <div class="row">
        @foreach($offers as $offer)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $offer->title }}</h5>
                        <p class="card-text"><strong>Durée :</strong> {{ $offer->duration }} mois</p>
                        <p class="card-text"><strong>Prix :</strong> {{ $offer->price }} DT</p>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('user.subscription.create', ['offer_id' => $offer->id]) }}" class="btn btn-primary w-100">
                            Choisir cette offre
                        </a>
                        
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


<!--

  

    <h3>S’abonner</h3>
    <form action="{{ route('user.subscription.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Choisir une offre :</label>
            <select name="offer_id" class="form-control" required>
                @foreach($offers as $offer)
                    <option value="{{ $offer->id }}">{{ $offer->title }} - {{ $offer->duration }} mois - {{ $offer->price }} DH</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Date de début :</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Souscrire</button>
    </form>-->
@endsection
