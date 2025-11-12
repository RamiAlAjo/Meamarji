<?php
// app/Models/AboutBannerSection.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutBannerSection extends Model
{
    protected $table = 'about_banner_sections';

    protected $fillable = [
        'title_en', 'title_ar',
        'highlight_en', 'highlight_ar',
        'button_text_en', 'button_text_ar',
        'button_link', 'background_image'
    ];

    // Title (first line)
    public function getTitleAttribute()
    {
        return $this->{'title_' . app()->getLocale()} ?? $this->title_en;
    }

    // Highlighted part (e.g. "Dream Project")
    public function getHighlightAttribute()
    {
        return $this->{'highlight_' . app()->getLocale()} ?? $this->highlight_en;
    }

    // Button text
    public function getButtonTextAttribute()
    {
        return $this->{'button_text_' . app()->getLocale()} ?? $this->button_text_en;
    }
}
