<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionOffer;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserSubscriptionController extends Controller
{
    public function index()
    {
        $offers = SubscriptionOffer::all();
        $subscription = Subscription::where('user_id', Auth::id())->latest()->first();
        return view('user.subscription', compact('offers', 'subscription'));
    }


    public function create(Request $request)
    {
        $offers = SubscriptionOffer::all();
        $selectedOfferId = $request->query('offer_id');
    
        return view('user.createsubscription', compact('offers', 'selectedOfferId'));
    }
    


    public function store(Request $request)
    {
        $request->validate([
            'offer_id' => 'required|exists:subscription_offers,id',
            'start_date' => 'required|date|after_or_equal:today',
        ]);

        $offer = SubscriptionOffer::findOrFail($request->offer_id);
        $startDate = Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addMonths($offer->duration);

        Subscription::create([
            'user_id' => Auth::id(),
            'subscription_offer_id' => $offer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        return redirect()->route('user.subscription.show')->with('success', 'Abonnement effectué.');
    }


    public function show()
{
    //$subscription = Subscription::with('offer')
    $subscription = Subscription::where('user_id', Auth::id())->latest()->first();

    return view('user.voirmonsubscription', compact('subscription'));
}
}
