<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingCategory extends Model
{
    protected $fillable = ['name', 'icon_svg', 'link', 'is_all', 'order', 'is_active'];

    protected $casts = [
        'is_all' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
