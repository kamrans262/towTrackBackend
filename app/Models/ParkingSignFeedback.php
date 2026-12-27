<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class ParkingSignFeedback extends Model
{
    protected $fillable = [
        'user_id',
        'request_id',
        'feedback',
        'verdict',
    ];

    protected $casts = [
        'feedback' => 'integer',
    ];
}
