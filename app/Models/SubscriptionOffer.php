<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubscriptionOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'duration', 'price'
    ];

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }
}
