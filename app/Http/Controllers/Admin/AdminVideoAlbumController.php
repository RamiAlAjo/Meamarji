<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoAlbum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminVideoAlbumController extends Controller
{
    /**
     * Display a listing of video albums.
     */
 public function index()
{
    $videoAlbums = VideoAlbum::latest()->paginate(10);
    return view('admin.video-albums.index', compact('videoAlbums'));
}

    /**
     * Show the form for creating a new video album.
     */
    public function create()
    {
        return view('admin.video-albums.create');
    }

    /**
     * Store a newly created video album.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'album_name_en' => 'required|string|max:255',
            'album_name_ar' => 'required|string|max:255',
            'album_description_en' => 'nullable|string',
            'album_description_ar' => 'nullable|string',
        ]);

        $coverImagePath = $this->uploadCoverImage($request);

        VideoAlbum::create([
            'cover_image' => $coverImagePath,
            'album_name_en' => $request->album_name_en,
            'album_name_ar' => $request->album_name_ar,
            'album_description_en' => $request->album_description_en,
            'album_description_ar' => $request->album_description_ar,
        ]);

        return redirect()
            ->route('admin.admin.video-albums.index')
            ->with('success', 'Video album created successfully.');
    }

    /**
     * Show the form for editing the specified video album.
     */
    public function edit(VideoAlbum $videoAlbum)
    {
        return view('admin.video-albums.edit', compact('videoAlbum'));
    }

    /**
     * Update the specified video album.
     */
    public function update(Request $request, VideoAlbum $videoAlbum)
    {
        $request->validate([
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'album_name_en' => 'required|string|max:255',
            'album_name_ar' => 'required|string|max:255',
            'album_description_en' => 'nullable|string',
            'album_description_ar' => 'nullable|string',
        ]);

        $coverImagePath = $videoAlbum->cover_image;

        if ($request->hasFile('cover_image')) {
            $this->deleteImage($videoAlbum->cover_image);
            $coverImagePath = $this->uploadCoverImage($request);
        }

        $videoAlbum->update([
            'cover_image' => $coverImagePath,
            'album_name_en' => $request->album_name_en,
            'album_name_ar' => $request->album_name_ar,
            'album_description_en' => $request->album_description_en,
            'album_description_ar' => $request->album_description_ar,
        ]);

        return redirect()
            ->route('admin.admin.video-albums.index')
            ->with('success', 'Video album updated successfully.');
    }

    /**
     * Remove the video album and its cover.
     */
    public function destroy(VideoAlbum $videoAlbum)
    {
        $this->deleteImage($videoAlbum->cover_image);
        $videoAlbum->delete();

        return redirect()
            ->route('admin.admin.video-albums.index')
            ->with('success', 'Video album deleted successfully.');
    }

    // =================================================================
    // Helper Methods
    // =================================================================

    private function uploadCoverImage(Request $request): ?string
    {
        if (!$request->hasFile('cover_image')) {
            return null;
        }

        $file = $request->file('cover_image');
        $directory = public_path('uploads/video-albums');

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
        $file->move($directory, $filename);

        return 'uploads/video-albums/' . $filename;
    }

    private function deleteImage(?string $path): void
    {
        if (!$path) return;

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}