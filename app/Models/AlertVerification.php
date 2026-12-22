<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertVerification extends Model
{
    protected $fillable = ['alert_id','user_id','vote_type','device_id'];

    public function alert() { return $this->belongsTo(Alert::class); }

    public function user() { return $this->belongsTo(User::class); }
}
