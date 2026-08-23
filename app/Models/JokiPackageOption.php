<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JokiPackageOption extends Model
{
    protected $fillable = [
        'joki_package_id', 'group_label', 'label', 'price', 'original_price',
        'discount_label', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function package()
    {
        return $this->belongsTo(JokiPackage::class, 'joki_package_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
