<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeTowContent extends Model
{
    protected $fillable = ['content', 'is_active'];

    protected $casts = [
        'content' => 'array',
        'is_active' => 'boolean',
    ];
}
