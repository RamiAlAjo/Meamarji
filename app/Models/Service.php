<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title_en', 'title_ar',
        'description_en', 'description_ar',
        'slug', 'icon', 'order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Accessors for current locale
    public function getTitleAttribute()
    {
        return $this->{'title_' . app()->getLocale()};
    }

    public function getDescriptionAttribute()
    {
        return $this->{'description_' . app()->getLocale()};
    }
}