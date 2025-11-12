<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurMissionWithStats extends Model
{
    use HasFactory;

    protected $table = 'our_mission_with_stats';

    protected $fillable = [
        'title_en', 'title_ar',
        'subtitle_en', 'subtitle_ar',
        'description_en', 'description_ar',
        'image_left', 'image_right',
        'years',
        'stats',
        'stats_title_en', 'stats_title_ar',
    ];

protected $casts = [
    'stats' => 'json',
];
}
