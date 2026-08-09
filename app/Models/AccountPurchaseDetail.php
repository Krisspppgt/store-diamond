<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountPurchaseDetail extends Model
{
    protected $fillable = ['order_id', 'game_account_id'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function gameAccount()
    {
        return $this->belongsTo(GameAccount::class);
    }
}
