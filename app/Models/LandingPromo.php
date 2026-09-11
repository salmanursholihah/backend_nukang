<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LandingPromo extends Model
{
    protected $fillable = [
        'title', 'description', 'button_text', 'button_link',
        'text_theme', 'button_theme', 'background_class', 'background_image',
        'order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function getBackgroundImageUrlAttribute(): ?string
    {
        return $this->background_image ? Storage::url($this->background_image) : null;
    }
}
