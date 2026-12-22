<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    protected $fillable = [
        'payout_handle',
        'method_id',
        'user_id',
        'amount',
        'payout_method',
        'payout_details',
        'transaction_id',
        'status',
        'notes',
        'paypal_email',
        'payoneer_email',
        'payoneer_customer_id',
        'account_holder',
        'bank_name',
        'account_number',
        'routing_number',
        'account_type',
    ];



    public function user() {
        return $this->belongsTo(User::class);
    }

    public function method()
    {
        return $this->belongsTo(PaymentMethod::class, 'method_id');
    }
}
