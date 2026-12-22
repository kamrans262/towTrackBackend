<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSpot extends Model
{
    protected $fillable = [
        'user_id',
        'latitude',
        'longitude',
        'location_name',
        'street_name',
        'note',
        'visibility'
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float'
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for private spots
     */
    public function scopePrivateSpots($query, $userId)
    {
        return $query->where('user_id', $userId)
                     ->where('visibility', 'private');
    }

    /**
     * Scope for public spots
     */
    public function scopePublicSpots($query)
    {
        return $query->where('visibility', 'public');
    }

    /**
     * Get nearby spots within radius (in kilometers)
     */
    public function scopeNearby($query, $latitude, $longitude, $radius = 5)
    {
        return $query->selectRaw(
            "*,
            (6371 * acos(cos(radians(?)) * cos(radians(latitude))
            * cos(radians(longitude) - radians(?))
            + sin(radians(?)) * sin(radians(latitude)))) AS distance",
            [$latitude, $longitude, $latitude]
        )
        ->having('distance', '<=', $radius)
        ->orderBy('distance', 'asc');
    }
}