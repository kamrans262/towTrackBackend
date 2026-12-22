<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
     protected $fillable = [
        'user_id',
        'cycle',
        'amount',
        'rank',
        'eligible',
        'type',
        'payout_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
