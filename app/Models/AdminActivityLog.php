<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminActivityLog extends Model
{
    protected $fillable = ['admin_id', 'action', 'changed_data'];

    protected $casts = [
        'changed_data' => 'array'
    ];

    public function admin() {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
