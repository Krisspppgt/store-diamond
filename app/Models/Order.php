<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_number', 'user_id', 'order_type',
        'total_price', 'whatsapp_number', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function topupDetail()
    {
        return $this->hasOne(TopupDetail::class);
    }

    public function jokiDetail()
    {
        return $this->hasOne(JokiDetail::class);
    }

    public function accountPurchaseDetail()
    {
        return $this->hasOne(AccountPurchaseDetail::class);
    }

    public function getDetailAttribute()
    {
        return match ($this->order_type) {
            'topup' => $this->topupDetail,
            'joki' => $this->jokiDetail,
            'account' => $this->accountPurchaseDetail,
        };
    }
}
