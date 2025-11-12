<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AdminAboutSectionController extends Controller
{
    // === INDEX ===
    public function index()
    {
        $section = AboutSection::first();
        return view('admin.homepage.about_section.index', compact('section'));
    }

    // === CREATE ===
    public function create()
    {
        if (AboutSection::exists()) {
            $section = AboutSection::first();
            return redirect()
                ->route('admin.about_section.edit', $section)
                ->with('info', 'Only one About Section is allowed.');
        }

        return view('admin.homepage.about_section.create');
    }

    // === STORE ===
    public function store(Request $request)
    {
        if (AboutSection::exists()) {
            return redirect()
                ->route('admin.about_section.index')
                ->with('error', 'Only one About Section is allowed.');
        }

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link_text_en' => 'nullable|string|max:50',
            'link_text_ar' => 'nullable|string|max:50',
            'link_url' => 'nullable|url',
        ]);

        // Ensure upload folder exists
        $uploadPath = public_path('uploads/about_section');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // Save image directly to /public/uploads/about_section
        $fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
        $request->file('image')->move($uploadPath, $fileName);
        $validated['image'] = 'uploads/about_section/' . $fileName;

        AboutSection::create($validated);

        return redirect()
            ->route('admin.about_section.index')
            ->with('success', 'About Section created successfully.');
    }

    // === EDIT ===
    public function edit($id)
    {
        $section = AboutSection::firstOrFail();
        return view('admin.homepage.about_section.edit', compact('section'));
    }

    // === UPDATE ===
    public function update(Request $request, $id)
    {
        $section = AboutSection::firstOrFail();

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link_text_en' => 'nullable|string|max:50',
            'link_text_ar' => 'nullable|string|max:50',
            'link_url' => 'nullable|url',
        ]);

        $uploadPath = public_path('uploads/about_section');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // Replace image if a new one is uploaded
        if ($request->hasFile('image')) {
            if ($section->image && file_exists(public_path($section->image))) {
                unlink(public_path($section->image));
            }

            $fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($uploadPath, $fileName);
            $validated['image'] = 'uploads/about_section/' . $fileName;
        }

        $section->update($validated);

        return redirect()
            ->route('admin.about_section.index')
            ->with('success', 'About Section updated successfully.');
    }

    // === DESTROY ===
    public function destroy($id)
    {
        $section = AboutSection::firstOrFail();

        // Delete image file if it exists
        if ($section->image && file_exists(public_path($section->image))) {
            unlink(public_path($section->image));
        }

        $section->delete();

        return redirect()
            ->route('admin.about_section.index')
            ->with('success', 'About Section deleted successfully.');
    }
}