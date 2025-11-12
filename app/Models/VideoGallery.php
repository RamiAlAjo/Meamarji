<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoGallery extends Model
{
    use SoftDeletes;

    // Tell Laravel: "My table is video_gallery, not video_galleries"
    protected $table = 'video_gallery';

    protected $fillable = [
        'video_album_id', 'video', 'video_url', 'thumbnail',
        'title_en', 'title_ar', 'description_en', 'description_ar',
        'filesize', 'mime_type', 'duration', 'status', 'sort_order'
    ];

    protected $casts = ['status' => 'boolean'];

    public function album()
    {
        return $this->belongsTo(VideoAlbum::class, 'video_album_id');
    }
}
