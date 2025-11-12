@extends('admin.layouts.app')

@section('title', 'Edit Video')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Video</h3>
                    <a href="{{ route('admin.admin.video-gallery.index') }}" class="btn btn-light btn-sm">
                        Back to Gallery
                    </a>
                </div>

                <div class="card-body">

                    {{-- Success / Error --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form id="video-edit-form"
                          action="{{ route('admin.admin.video-gallery.update', $video) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Album selection --}}
                        <div class="mb-4">
                            <label for="video_album_id" class="form-label fw-bold">
                                Album <span class="text-danger">*</span>
                            </label>
                            <select name="video_album_id" id="video_album_id" class="form-select" required>
                                <option value="">Select an Album</option>
                                @foreach ($albums as $id => $title)
                                    <option value="{{ $id }}"
                                        {{ old('video_album_id', $video->video_album_id) == $id ? 'selected' : '' }}>
                                        {{ $title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('video_album_id')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Current Video Info --}}
                        <div class="mb-4">
                            <h5 class="fw-bold">Current Video</h5>
                            <div class="border rounded p-3 bg-light">
                                @if ($video->video_url)
                                    <p><strong>Type:</strong> <span class="badge bg-info">External URL</span></p>
                                    <p><strong>URL:</strong> <a href="{{ $video->video_url }}" target="_blank">{{ Str::limit($video->video_url, 60) }}</a></p>
                                @elseif ($video->video)
                                    <p><strong>Type:</strong> <span class="badge bg-primary">Local File</span></p>
                                    <p><strong>File:</strong> {{ basename($video->video) }}</p>
                                    <video controls class="w-100" style="max-height: 200px;">
                                        <source src="{{ asset($video->video) }}" type="{{ $video->mime_type }}">
                                        Your browser does not support the video tag.
                                    </video>
                                @else
                                    <p class="text-muted">No video source</p>
                                @endif
                            </div>
                        </div>

                        {{-- Replace Video Source --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Replace Video (Optional)</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="file"
                                           name="video"
                                           id="video_file"
                                           class="form-control"
                                           accept="video/mp4,video/mov,video/avi,video/wmv">
                                    <small class="form-text text-muted">MP4, MOV, AVI, WMV – max 100 MB</small>
                                    @error('video')
                                        <span class="text-danger small d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <input type="url"
                                           name="video_url"
                                           id="video_url"
                                           class="form-control"
                                           placeholder="https://youtube.com/watch?v=…"
                                           value="{{ old('video_url') }}">
                                    <small class="form-text text-muted">YouTube, Vimeo, or direct link</small>
                                    @error('video_url')
                                        <span class="text-danger small d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-text text-muted mt-2">
                                <strong>Leave both empty</strong> to keep current video.
                            </div>
                        </div>

                        {{-- Current Thumbnail --}}
                        @if ($video->thumbnail)
                            <div class="mb-4">
                                <label class="form-label fw-bold">Current Thumbnail</label>
                                <img src="{{ asset($video->thumbnail) }}"
                                     alt="Thumbnail"
                                     class="img-thumbnail"
                                     style="max-width: 180px; max-height: 120px; object-fit: cover;">
                            </div>
                        @endif

                        {{-- Shared settings --}}
                        <div class="mb-4">
                            <h5 class="fw-bold">Settings</h5>

                            <div class="form-check mb-3">
                                <input type="checkbox"
                                       name="status"
                                       id="status"
                                       class="form-check-input"
                                       value="1"
                                       {{ old('status', $video->status) ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">Visible</label>
                                <small class="form-text text-muted d-block">
                                    Uncheck to hide from front-end.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number"
                                       name="sort_order"
                                       id="sort_order"
                                       class="form-control"
                                       value="{{ old('sort_order', $video->sort_order) }}"
                                       min="0">
                                <small class="form-text text-muted">Higher = appears later</small>
                            </div>
                        </div>

                        {{-- Video Details --}}
                        <div class="mb-4">
                            <h5 class="fw-bold">Video Details</h5>
                            <div class="card">
                                <div class="card-body">

                                    <div class="mb-3">
                                        <label for="title_en" class="form-label">Title (English)</label>
                                        <input type="text"
                                               name="title_en"
                                               id="title_en"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('title_en', $video->title_en) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="title_ar" class="form-label">Title (Arabic)</label>
                                        <input type="text"
                                               name="title_ar"
                                               id="title_ar"
                                               class="form-control"
                                               dir="rtl"
                                               maxlength="255"
                                               value="{{ old('title_ar', $video->title_ar) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="description_en" class="form-label">Description (English)</label>
                                        <textarea name="description_en"
                                                  id="description_en"
                                                  class="form-control"
                                                  rows="3">{{ old('description_en', $video->description_en) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description_ar" class="form-label">Description (Arabic)</label>
                                        <textarea name="description_ar"
                                                  id="description_ar"
                                                  class="form-control"
                                                  rows="3"
                                                  dir="rtl">{{ old('description_ar', $video->description_ar) }}</textarea>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    class="btn btn-danger"
                                    id="submit-btn">
                                <span id="submit-text">Update Video</span>
                                <span id="submit-spinner"
                                      class="spinner-border spinner-border-sm d-none"
                                      role="status"
                                      aria-hidden="true"></span>
                            </button>
                            <a href="{{ route('admin.admin.video-gallery.index') }}"
                               class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle file / URL
    const fileInput = document.getElementById('video_file');
    const urlInput  = document.getElementById('video_url');

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) {
            urlInput.disabled = true;
            urlInput.value = '';
        } else {
            urlInput.disabled = false;
        }
    });

    urlInput.addEventListener('input', () => {
        if (urlInput.value.trim()) {
            fileInput.disabled = true;
            fileInput.value = '';
        } else {
            fileInput.disabled = false;
        }
    });

    // Submit spinner
    document.getElementById('video-edit-form').addEventListener('submit', () => {
        const btn   = document.getElementById('submit-btn');
        const txt   = document.getElementById('submit-text');
        const spin  = document.getElementById('submit-spinner');
        btn.disabled = true;
        txt.classList.add('d-none');
        spin.classList.remove('d-none');
    });
</script>
@endpush
@endsection