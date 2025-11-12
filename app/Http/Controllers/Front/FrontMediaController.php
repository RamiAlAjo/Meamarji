<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\VideoAlbum;
use Illuminate\Http\Request;

class FrontMediaController extends Controller
{
    public function index()
    {
$heroSlides = \App\Models\HeroSlide::where('is_active', true)
                    ->orderBy('order')
                    ->get();

        // === IMAGE ALBUMS ===
        $albums = Album::with(['gallery' => function ($query) {
            $query->where('status', true)
                  ->orderBy('id'); // No sort_order
        }])
        ->whereHas('gallery', function ($query) {
            $query->where('status', true);
        })
        ->orderBy('created_at', 'desc') // or use ->orderBy('id', 'desc')
        ->get();

        // === VIDEO ALBUMS ===
        $videoAlbums = VideoAlbum::with(['videos' => function ($query) {
            $query->where('status', true)
                  ->orderBy('id'); // No sort_order
        }])
        ->whereHas('videos', function ($query) {
            $query->where('status', true);
        })
        ->orderBy('created_at', 'desc') // or use ->orderBy('id', 'desc')
        ->get();

        return view('front.media', compact('albums', 'videoAlbums','heroSlides'));
    }
}