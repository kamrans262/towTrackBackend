<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertImage extends Model
{
    protected $fillable = ['alert_id', 'image_path'];

    public function alert() {
        return $this->belongsTo(Alert::class);
    }
}
