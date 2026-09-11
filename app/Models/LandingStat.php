<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingStat extends Model
{
    protected $fillable = ['label', 'target_value', 'is_decimal', 'order', 'is_active'];

    protected $casts = [
        'is_decimal' => 'boolean',
        'is_active' => 'boolean',
        'target_value' => 'float',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
