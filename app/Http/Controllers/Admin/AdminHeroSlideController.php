<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminHeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('order')->get();
        return view('admin.hero_slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero_slides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'required|image|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // Upload image to public/uploads/hero_slides
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))
                        . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/hero_slides'), $filename);
            $validated['image_path'] = 'uploads/hero_slides/' . $filename;
        }

        HeroSlide::create($validated);

        return redirect()->route('admin.hero_slides.index')->with('success', 'Hero slide created successfully.');
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero_slides.edit', compact('heroSlide'));
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // Replace old image if new one uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($heroSlide->image_path && file_exists(public_path($heroSlide->image_path))) {
                unlink(public_path($heroSlide->image_path));
            }

            $image = $request->file('image');
            $filename = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))
                        . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/hero_slides'), $filename);
            $validated['image_path'] = 'uploads/hero_slides/' . $filename;
        }

        $heroSlide->update($validated);

        return redirect()->route('admin.hero_slides.index')->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->image_path && file_exists(public_path($heroSlide->image_path))) {
            unlink(public_path($heroSlide->image_path));
        }

        $heroSlide->delete();

        return redirect()->route('admin.hero_slides.index')->with('success', 'Hero slide deleted successfully.');
    }
}
