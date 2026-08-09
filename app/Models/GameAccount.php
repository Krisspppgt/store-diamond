<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameAccount extends Model
{
    protected $fillable = [
        'seller_id', 'whatsapp_number', 'title', 'description', 'rank',
        'game_login_encrypted', 'price', 'status'
    ];

    protected $casts = [
        'game_login_encrypted' => 'encrypted',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function images()
    {
        return $this->hasMany(GameAccountImage::class);
    }
}
