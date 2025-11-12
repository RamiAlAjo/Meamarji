<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\AboutSection;
use App\Models\Project;
use App\Models\Album;


class FrontHomeController extends Controller
{

public function index()
{
    $services = Service::orderBy('order')->get();
    $about    = AboutSection::first();

    $projects = Project::with('categories')
        ->inRandomOrder()
        ->limit(2)
        ->get();

    $heroSlides = \App\Models\HeroSlide::where('is_active', true)
                    ->orderBy('order')
                    ->get();

    $albums = Album::with(['gallery' => fn($q) => $q->where('status', true)->orderBy('id')])
        ->whereHas('gallery', fn($q) => $q->where('status', true))
        ->orderBy('created_at', 'desc')
        ->get();

    return view('front.homepage', compact(
        'services', 'about', 'projects', 'albums', 'heroSlides'
    ));
}

}
