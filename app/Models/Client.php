<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_title_en',
        'client_title_ar',
        'client_image',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Get the image URL.
     *
     * @return string
     */
    public function getImageUrlAttribute(): string
{
    return $this->client_image
        ? asset($this->client_image)  // ← Now works with uploads/
        : 'https://via.placeholder.com/120x60?text=Logo';
}

    /**
     * Scope: Order clients by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Get the title based on current locale.
     *
     * @return string
     */
    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar'
            ? $this->client_title_ar
            : $this->client_title_en;
    }
}