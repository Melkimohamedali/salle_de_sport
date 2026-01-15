<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Abonnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'subscription_offer_id', 'start_date', 'end_date', 'status'
    ];

    // Un abonnement appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un abonnement appartient à une offre
    public function subscriptionOffer()
    {
        return $this->belongsTo(SubscriptionOffer::class);
    }
}
