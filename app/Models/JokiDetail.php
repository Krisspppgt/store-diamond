<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JokiDetail extends Model
{
    protected $fillable = [
        'order_id', 'joki_package_id', 'joki_package_option_id',
        'game_login_encrypted', 'hero_request', 'notes'
    ];

    protected $casts = [
        'game_login_encrypted' => 'encrypted',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function package()
    {
        return $this->belongsTo(JokiPackage::class, 'joki_package_id');
    }
    public function option()
    {
    return $this->belongsTo(JokiPackageOption::class, 'joki_package_option_id');
    }
}
