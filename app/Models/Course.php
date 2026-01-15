<?php

namespace App\Models;
use App\Models\Salle;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'salle_id', 'title', 'description', 'start_time', 'end_time', 'capacite', 'status'
    ];

    public function coach()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function salle()
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }



    public function participants()
{
    return $this->belongsToMany(User::class, 'course_user')->withTimestamps();
}

    /*
    public static function checkConflict($start_time, $end_time, $salle_id)
    {
        return self::where('salle_id', $salle_id)
            ->where(function ($query) use ($start_time, $end_time) {
                $query->whereBetween('start_time', [$start_time, $end_time])
                      ->orWhereBetween('end_time', [$start_time, $end_time])
                      ->orWhere(function ($query) use ($start_time, $end_time) {
                          $query->where('start_time', '<', $start_time)
                                ->where('end_time', '>', $end_time);
                      });
            })
            ->exists();
    }*/

    
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REFUSED = 'rejected';
}
