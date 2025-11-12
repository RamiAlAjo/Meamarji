<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminServicesController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index()
    {
        $services = Service::orderBy('order')->get();
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'description_en' => 'required|string',
        'description_ar' => 'required|string',
        'icon' => 'nullable|string|max:100',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4048',
        'is_active' => 'boolean',
    ]);

    $data = $request->only(['title_en', 'title_ar', 'description_en', 'description_ar', 'icon', 'is_active']);
    $data['slug'] = Str::slug($request->title_en);
    $data['order'] = Service::max('order') + 1;

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads/services', $filename, 'public');
        $data['image'] = $path; // e.g., uploads/services/1234567890_image.jpg
    }

    Service::create($data);

    return redirect()->route('admin.services.index')
        ->with('success', __('Service created successfully.'));
}
    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, Service $service)
{
    $validated = $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'description_en' => 'required|string',
        'description_ar' => 'required|string',
        'icon' => 'nullable|string|max:100',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4048',
        'is_active' => 'boolean',
    ]);

    $data = $request->only(['title_en', 'title_ar', 'description_en', 'description_ar', 'icon', 'is_active']);
    $data['slug'] = Str::slug($request->title_en);

    if ($request->hasFile('image')) {
        // Delete old image
        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads/services', $filename, 'public');
        $data['image'] = $path;
    }

    $service->update($data);

    return redirect()->route('admin.services.index')
        ->with('success', __('Service updated successfully.'));
}

    /**
     * Remove the specified service.
     */
    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', __('Service deleted successfully.'));
    }

    /**
     * Reorder services via drag & drop.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:services,id',
        ]);

        foreach ($request->order as $index => $id) {
            Service::where('id', $id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Order updated successfully.']);
    }

    /**
     * Toggle active status.
     */
    public function toggleActive(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);

        return back()->with('success', __('Active status updated.'));
    }
}