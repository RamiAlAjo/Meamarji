<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoAlbum extends Model
{
    protected $fillable = [
        'cover_image', 'album_name_en', 'album_name_ar',
        'album_description_en', 'album_description_ar',
        'status',
    ];

    protected $casts = ['status' => 'boolean'];

    public function videos(): HasMany
    {
        return $this->hasMany(VideoGallery::class, 'video_album_id');
    }
}
