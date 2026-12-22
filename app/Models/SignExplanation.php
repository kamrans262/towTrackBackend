<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SignExplanation extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
        'question',
        'explanation'
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get user's history
     */
    public function scopeUserHistory($query, $userId)
    {
        return $query->where('user_id', $userId)
                     ->latest();
    }
}