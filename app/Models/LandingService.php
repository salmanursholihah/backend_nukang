<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LandingService extends Model
{
    protected $fillable = [
        'category_name', 'title', 'provider_name', 'provider_avatar_initial',
        'provider_avatar_image', 'rating', 'price_label', 'price',
        'image_path', 'image_gradient_class', 'link', 'order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'float',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->provider_avatar_image ? Storage::url($this->provider_avatar_image) : null;
    }
}
