<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'payment_gateway', 'gateway_transaction_id',
        'qr_string', 'qr_image_url', 'amount',
        'payment_status', 'expired_at', 'paid_at', 'callback_payload'
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'paid_at' => 'datetime',
        'callback_payload' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function isExpired(): bool
    {
        return $this->payment_status === 'pending' && now()->greaterThan($this->expired_at);
    }
}
