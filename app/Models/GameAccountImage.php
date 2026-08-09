<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameAccountImage extends Model
{
    protected $fillable = ['game_account_id', 'image_path'];

    public function gameAccount()
    {
        return $this->belongsTo(GameAccount::class);
    }
}
