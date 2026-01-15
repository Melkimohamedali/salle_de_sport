<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'subscription_offer_id', 'start_date', 'end_date'];

    public function offer()
    {
        return $this->belongsTo(SubscriptionOffer::class, 'subscription_offer_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isActive()
    {
        return now()->between($this->start_date, $this->end_date);
    }


    public function subscriptionOffer()
{
    return $this->belongsTo(SubscriptionOffer::class);
}

}
