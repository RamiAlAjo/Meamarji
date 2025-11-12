<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('categories')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'short_description_en' => 'nullable|string',
            'short_description_ar' => 'nullable|string',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images'   => 'required|array|min:1',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $imagePaths = [];
        foreach ($request->file('images') as $image) {
            $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/projects'), $fileName);
            $imagePaths[] = 'uploads/projects/' . $fileName;
        }

        $validated['image_path'] = $imagePaths;
        $validated['slug'] = $this->generateUniqueSlug($validated['title_en']);

        $project = Project::create($validated);
        $project->categories()->sync($request->categories);

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Project created with ' . count($imagePaths) . ' image(s).');
    }

    public function edit(string $id)
    {
        $project = Project::with('categories')->findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        $selectedCategories = $project->categories->pluck('id')->toArray();

        return view('admin.projects.edit', compact('project', 'categories', 'selectedCategories'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'short_description_en' => 'nullable|string',
            'short_description_ar' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images'   => 'nullable|array',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $currentImages = $project->image_path;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/projects'), $fileName);
                $currentImages[] = 'uploads/projects/' . $fileName;
            }
        }

        $validated['image_path'] = $currentImages;

        if ($request->title_en !== $project->title_en) {
            $validated['slug'] = $this->generateUniqueSlug($request->title_en, $project->id);
        }

        $project->update($validated);
        $project->categories()->sync($request->categories);

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Project updated.');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        foreach ($project->image_path as $path) {
            $file = public_path($path);
            if (file_exists($file)) {
                unlink($file);
            }
        }

        $project->delete();

        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Project deleted.');
    }

    // === DELETE SINGLE IMAGE (AJAX) ===
   // In AdminProjectController

public function deleteImage(Request $request, Project $project)
{
    $index = $request->input('index');
    $path = $request->input('path');

    // Ensure image_path is array
    $images = is_array($project->image_path) ? $project->image_path : [];

    // Validate index and path
    if (!isset($images[$index]) || $images[$index] !== $path) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid image index or path.'
        ], 400);
    }

    // Delete file from disk
    $filePath = public_path($path);
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    // Remove from array and reindex
    unset($images[$index]);
    $project->image_path = array_values($images);
    $project->save();

    return response()->json([
        'success' => true,
        'message' => 'Image deleted successfully.',
        'remaining' => count($project->image_path)
    ]);
}



    private function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;

        while (Project::where('slug', $slug)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}