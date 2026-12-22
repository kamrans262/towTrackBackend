<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles,HasApiTokens,SoftDeletes;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function avatar(): Attribute
    {


        return Attribute::make(
            get: fn ($value) =>  is_null($value) ? asset('assets/images/default.png') : $value,
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\CustomResetPassword($token));
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUser($query) {
        return $query->where('role', 'user');
    }

    public function vehicles() {
        return $this->hasMany(Vehicle::class);
    }

    public function alerts() {
        return $this->hasMany(Alert::class);
    }
    public function rewards() {
        return $this->hasMany(Reward::class);
    }

    public function payoutRequests() {
        return $this->hasMany(PayoutRequest::class);
    }

    public function verifications()
    {
        return $this->hasMany(AlertVerification::class);
    }

    public function verifiedAlerts() { return $this->alerts()->where('status','verified'); }

    public function devices()
    {
        return $this->hasMany(UserDevice::class, 'user_id');
    }




}
