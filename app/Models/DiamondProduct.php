<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiamondProduct extends Model
{
    protected $fillable = ['name', 'diamond_amount', 'price', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function topupDetails()
    {
        return $this->hasMany(TopupDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
