<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminAboutUsController extends Controller
{
    public function index()
    {
        $about = AboutUs::first();
        return view('admin.about_us.index', compact('about'));
    }

    public function create()
    {
        if (AboutUs::exists()) {
            $about = AboutUs::first();
            return redirect()
                ->route('admin.about_us.edit', $about)
                ->with('info', 'Only one About Us section is allowed. Editing the existing one.');
        }

        $about = new AboutUs();
        return view('admin.about_us.create', compact('about'));
    }

    public function edit($id)
    {
        $about = AboutUs::firstOrFail();
        return view('admin.about_us.create', compact('about'));
    }

    public function store(Request $request)
    {
        if (AboutUs::exists()) {
            return redirect()
                ->route('admin.about_us.index')
                ->with('error', 'Only one About Us section is allowed.');
        }

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',

            'skills' => 'required|array|min:1|max:3',
            'skills.0.name_en' => 'required|string|max:255',
            'skills.0.name_ar' => 'required|string|max:255',
            'skills.0.percentage' => 'required|integer|min:0|max:100',

            'skills.*.name_en' => 'nullable|string|max:255',
            'skills.*.name_ar' => 'nullable|string|max:255',
            'skills.*.percentage' => 'nullable|integer|min:0|max:100',
        ]);

        $uploadPath = public_path('uploads/about');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
        $request->file('image')->move($uploadPath, $fileName);
        $validated['image'] = 'uploads/about/' . $fileName;

        $about = AboutUs::create($validated);

        // Invalidate cache immediately
        Cache::forget('about_us_section');

        return redirect()
            ->route('admin.about_us.edit', $about)
            ->with('success', 'About Us section created successfully.');
    }

    public function update(Request $request, $id)
    {
        $about = AboutUs::firstOrFail();

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            'skills' => 'required|array|min:1|max:3',
            'skills.0.name_en' => 'required|string|max:255',
            'skills.0.name_ar' => 'required|string|max:255',
            'skills.0.percentage' => 'required|integer|min:0|max:100',

            'skills.*.name_en' => 'nullable|string|max:255',
            'skills.*.name_ar' => 'nullable|string|max:255',
            'skills.*.percentage' => 'nullable|integer|min:0|max:100',
        ]);

        $uploadPath = public_path('uploads/about');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        if ($request->hasFile('image')) {
            if ($about->image && file_exists(public_path($about->image))) {
                unlink(public_path($about->image));
            }

            $fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($uploadPath, $fileName);
            $validated['image'] = 'uploads/about/' . $fileName;
        }

        $about->update($validated);

        // Invalidate cache
        Cache::forget('about_us_section');

        return redirect()
            ->route('admin.about_us.index')
            ->with('success', 'About Us section updated successfully.');
    }

    public function destroy($id)
    {
        $about = AboutUs::firstOrFail();

        if ($about->image && file_exists(public_path($about->image))) {
            unlink(public_path($about->image));
        }

        $about->delete();

        // Invalidate cache
        Cache::forget('about_us_section');

        return redirect()
            ->route('admin.about_us.index')
            ->with('success', 'About Us section deleted successfully.');
    }
}
