<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TowingPattern extends Model
{
    protected $fillable = [
        'city',
        'zip_code',
        'intensity',
        'zip_boundary',
        'last_updated',
        'community_report_count',
        'public_report_count',
        'peak_period'
    ];

    protected $casts = [
        'zip_boundary' => 'array',
        'last_updated' => 'datetime',
        'community_report_count' => 'integer',
        'public_report_count' => 'integer'
    ];

    /**
     * Scope to filter by city
     */
    public function scopeByCity($query, $city = 'Houston')
    {
        return $query->where('city', $city);
    }

    /**
     * Scope to filter by intensity
     */
    public function scopeByIntensity($query, $intensity)
    {
        return $query->where('intensity', $intensity);
    }
}