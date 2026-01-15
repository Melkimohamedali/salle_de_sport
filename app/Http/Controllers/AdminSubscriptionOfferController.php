<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionOffer;

class AdminSubscriptionOfferController extends Controller
{
    public function index()
    {
        $offers = SubscriptionOffer::all();
        return view('admin.subscription_offers.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.subscription_offers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric',
        ]);

        SubscriptionOffer::create($request->all());

        return redirect()->route('admin.subscription_offers.index')->with('success', 'Offre d\'abonnement créée.');
    }
}
