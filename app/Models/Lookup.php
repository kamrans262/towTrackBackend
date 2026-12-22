<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lookup extends Model
{
    protected $fillable = [
        'city_name', 'city_code', 'lookup_url', 'button_text', 'type', 'tips'
    ];

    protected $casts = [
        'tips' => 'array',
    ];
}
