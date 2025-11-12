<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $table = 'about_sections';

    protected $fillable = [
        'title_en', 'title_ar',
        'description_en', 'description_ar',
        'image',
        'link_text_en', 'link_text_ar',
        'link_url',
    ];

    // Accessors for current locale
    public function getTitleAttribute()
    {
        return $this->{'title_' . app()->getLocale()} ?? $this->title_en;
    }

    public function getDescriptionAttribute()
    {
        return $this->{'description_' . app()->getLocale()} ?? $this->description_en;
    }

    public function getLinkTextAttribute()
    {
        return $this->{'link_text_' . app()->getLocale()} ?? $this->link_text_en;
    }
}
