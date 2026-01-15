<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class AdminSubscriptionController extends Controller
{
    public function index()
{
    $subscriptions = Subscription::with('user', 'subscriptionOffer')->latest()->get();
    return view('admin.subscriptions.index', compact('subscriptions'));
}
}
