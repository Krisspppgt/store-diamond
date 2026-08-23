<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JokiPackage extends Model
{
    protected $fillable = ['name', 'star_range', 'image_path', 'price', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function jokiDetails()
    {
        return $this->hasMany(JokiDetail::class);
    }
    public function options()
    {
        return $this->hasMany(JokiPackageOption::class);
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
