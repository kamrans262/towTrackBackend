<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alert extends Model
{
    use SoftDeletes;


    protected $guarded = [];

    protected $dates = ['deleted_at'];


    public function user() {
        return $this->belongsTo(User::class);
    }
    public function vehicle() {
        return $this->belongsTo(Vehicle::class);
    }

    public function images() {
        return $this->hasMany(AlertImage::class);
    }

    public function verifications() { return $this->hasMany(AlertVerification::class); }

    public function upvotes() { return $this->verifications()->where('vote_type','upvote'); }

    public function downvotes() { return $this->verifications()->where('vote_type','downvote'); }

    public function hasPhoto(): bool { return !empty($this->image_path); }
}
