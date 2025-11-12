<?php
// app/Http/Controllers/Front/FrontAboutController.php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\OurMissionWithStats;
use App\Models\AboutBannerSection;
use App\Models\Client;
use Illuminate\Contracts\View\View;

class FrontAboutController extends Controller
{
    public function index(): View
    {
        $about   = AboutUs::first();
        $mission = OurMissionWithStats::first();
        $banner  = AboutBannerSection::first();
        $clients = Client::ordered()->get(); // ← NEW: All clients, sorted

          $heroSlides = \App\Models\HeroSlide::where('is_active', true)
                    ->orderBy('order')
                    ->get();

        return view('front.about', compact('about', 'mission', 'banner', 'clients','heroSlides'));
    }
}
