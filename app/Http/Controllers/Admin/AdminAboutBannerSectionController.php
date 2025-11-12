<?php
// app/Http/Controllers/Admin/AdminAboutBannerSectionController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutBannerSection;
use Illuminate\Http\Request;

class AdminAboutBannerSectionController extends Controller
{
    public function index()
    {
        $banner = AboutBannerSection::first();
        return view('admin.about_us.about_banner.index', compact('banner'));
    }

    public function create()
    {
        if (AboutBannerSection::exists()) {
            return redirect()
                ->route('admin.about_banner_section.edit', AboutBannerSection::first())
                ->with('info', 'Only one banner section is allowed. Editing the existing one.');
        }

        return view('admin.about_us.about_banner.create');
    }

    public function store(Request $request)
    {
        if (AboutBannerSection::exists()) {
            return redirect()
                ->route('admin.about_banner_section.index')
                ->with('error', 'Only one banner section is allowed.');
        }

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'highlight_en' => 'required|string|max:255',
            'highlight_ar' => 'nullable|string|max:255',
            'button_text_en' => 'nullable|string|max:255',
            'button_text_ar' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'background_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $path = $this->uploadImage($request, null);
        if ($path) $validated['background_image'] = $path;

        AboutBannerSection::create($validated);

        return redirect()
            ->route('admin.about_banner_section.index')
            ->with('success', 'Banner created successfully.');
    }

  public function edit(AboutBannerSection $about_banner_section)
{
    return view('admin.about_us.about_banner.edit', ['banner' => $about_banner_section]);
}
    public function update(Request $request, AboutBannerSection $about_banner_section)
    {
        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'highlight_en' => 'required|string|max:255',
            'highlight_ar' => 'nullable|string|max:255',
            'button_text_en' => 'nullable|string|max:255',
            'button_text_ar' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $path = $this->uploadImage($request, $about_banner_section);
        if ($path) $validated['background_image'] = $path;

        $about_banner_section->update($validated);

        return redirect()
            ->route('admin.about_banner_section.index')
            ->with('success', 'Banner updated successfully.');
    }

    public function destroy(AboutBannerSection $about_banner_section)
    {
        if ($about_banner_section->background_image && file_exists(public_path($about_banner_section->background_image))) {
            unlink(public_path($about_banner_section->background_image));
        }

        $about_banner_section->delete();

        return redirect()
            ->route('admin.about_banner_section.index')
            ->with('success', 'Banner deleted.');
    }

    private function uploadImage(Request $request, ?AboutBannerSection $banner)
    {
        if (!$request->hasFile('background_image')) return null;

        $uploadPath = public_path('uploads/about_banner');
        if (!file_exists($uploadPath)) mkdir($uploadPath, 0775, true);

        if ($banner?->background_image && file_exists(public_path($banner->background_image))) {
            unlink(public_path($banner->background_image));
        }

        $file = $request->file('background_image');
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $name);

        return 'uploads/about_banner/' . $name;
    }
}