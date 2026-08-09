<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupDetail extends Model
{
    protected $fillable = ['order_id', 'diamond_product_id', 'game_user_id', 'game_zone_id'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(DiamondProduct::class, 'diamond_product_id');
    }
}
