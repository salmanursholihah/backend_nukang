<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HowItWorksStep extends Model
{
    protected $fillable = ['step_number', 'icon_svg', 'title', 'description', 'order'];

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
