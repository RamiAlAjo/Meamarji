<?php
// app/Http/Controllers/Front/FrontProjectController.php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;

class FrontProjectController extends Controller
{
    public function index()
    {

        $heroSlides = \App\Models\HeroSlide::where('is_active', true)
                    ->orderBy('order')
                    ->get();

        $categories = Category::where('is_active', true)
                              ->orderBy('name_en')
                              ->get();

      $projects = Project::with(['categories' => function ($query) {
        $query->where('is_active', true);
    }])
    ->whereHas('categories', fn($q) => $q->where('is_active', true))
    ->orWhereDoesntHave('categories') // ← CORRECT: "or has no categories"
    ->orderBy('year_completed', 'desc')
    ->get();

        return view('front.project', compact('categories', 'projects','heroSlides'));
    }
}