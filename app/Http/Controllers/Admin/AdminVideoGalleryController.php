<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoGallery;
use App\Models\VideoAlbum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class AdminVideoGalleryController extends Controller
{
    /**
     * Display a listing of videos.
     */
    public function index()
    {
        $videos = VideoGallery::with('album')
            ->orderBy('video_album_id')
            ->orderBy('sort_order')
            ->paginate(20);

        return view('admin.video-gallery.index', compact('videos'));
    }

    /**
     * Show the form for creating a new video.
     */
    public function create()
    {
        $albums = Schema::hasColumn('video_albums', 'album_name_en')
            ? VideoAlbum::pluck('album_name_en', 'id')
            : (Schema::hasColumn('video_albums', 'album_name_ar')
                ? VideoAlbum::pluck('album_name_ar', 'id')
                : VideoAlbum::pluck('id', 'id'));

        return view('admin.video-gallery.create', compact('albums'));
    }

    /**
     * Store newly uploaded videos (MP4 only) or external URLs.
     */
    public function store(Request $request)
    {
        $request->validate([
            'video_album_id' => 'required|exists:video_albums,id',
            'video'          => 'required_without:video_url|mimes:mp4,mov,avi,wmv|max:102400', // 100MB
            'video_url'      => 'required_without:video|url',
            'videos_data'    => 'array',
            'videos_data.*.title_en' => 'nullable|string|max:255',
            'videos_data.*.title_ar' => 'nullable|string|max:255',
            'videos_data.*.description_en' => 'nullable|string',
            'videos_data.*.description_ar' => 'nullable|string',
            'status'         => 'boolean',
            'sort_order'     => 'integer|min:0',
        ]);

        $baseSortOrder = $request->sort_order ?? 0;
        $destinationPath = public_path('uploads/video-gallery');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $data = [
            'video_album_id' => $request->video_album_id,
            'title_en'       => $request->input('videos_data.0.title_en'),
            'title_ar'       => $request->input('videos_data.0.title_ar'),
            'description_en' => $request->input('videos_data.0.description_en'),
            'description_ar' => $request->input('videos_data.0.description_ar'),
            'status'         => $request->boolean('status'),
            'sort_order'     => $baseSortOrder,
        ];

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $originalName = $file->getClientOriginalName();
            $mime = $file->getClientMimeType();
            $size = $file->getSize();

            $filename = time() . '_' . uniqid() . '_' . $originalName;
            $file->move($destinationPath, $filename);

            $data['video'] = 'uploads/video-gallery/' . $filename;
            $data['filesize'] = $size;
            $data['mime_type'] = $mime;

            // Optional: generate thumbnail with FFMpeg later
        } else {
            $data['video_url'] = $request->video_url;
        }

        VideoGallery::create($data);

        return redirect()
            ->route('admin.admin.video-gallery.index')
            ->with('success', 'Video uploaded successfully.');
    }

    /**
     * Edit a specific video.
     */
    public function edit(VideoGallery $video)
    {
        $albums = Schema::hasColumn('video_albums', 'album_name_en')
            ? VideoAlbum::pluck('album_name_en', 'id')
            : (Schema::hasColumn('video_albums', 'album_name_ar')
                ? VideoAlbum::pluck('album_name_ar', 'id')
                : VideoAlbum::pluck('id', 'id'));

        return view('admin.video-gallery.edit', compact('video', 'albums'));
    }

    /**
     * Update an existing video.
     */
    public function update(Request $request, VideoGallery $video)
    {
        $request->validate([
            'video_album_id' => 'required|exists:video_albums,id',
            'video'          => 'nullable|mimes:mp4,mov,avi,wmv|max:102400',
            'video_url'      => 'nullable|url',
            'title_en'       => 'nullable|string|max:255',
            'title_ar'       => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'status'         => 'boolean',
            'sort_order'     => 'integer|min:0',
        ]);

        if ($request->hasFile('video')) {
            $this->deleteVideo($video->video);

            $file = $request->file('video');
            $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('uploads/video-gallery');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);

            $video->video = 'uploads/video-gallery/' . $filename;
            $video->filesize = $file->getSize();
            $video->mime_type = $file->getClientMimeType();
            $video->video_url = null;
        } elseif ($request->filled('video_url')) {
            $this->deleteVideo($video->video);
            $video->video_url = $request->video_url;
            $video->video = null;
        }

        $video->fill([
            'video_album_id' => $request->video_album_id,
            'title_en'       => $request->title_en,
            'title_ar'       => $request->title_ar,
            'description_en' => $request->description_en,
            'description_ar' => $request->description_ar,
            'status'         => $request->boolean('status'),
            'sort_order'     => $request->sort_order ?? 0,
        ])->save();

        return redirect()
            ->route('admin.admin.video-gallery.index')
            ->with('success', 'Video updated successfully.');
    }

    /**
     * Remove a video and delete file if local.
     */
    public function destroy(VideoGallery $video)
    {
        $this->deleteVideo($video->video);
        $video->delete();

        return redirect()
            ->route('admin.admin.video-gallery.index')
            ->with('success', 'Video deleted successfully.');
    }

    // =================================================================
    // Helper Methods
    // =================================================================

    private function deleteVideo(?string $path): void
    {
        if (!$path) return;

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}