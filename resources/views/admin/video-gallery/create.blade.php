@extends('admin.layouts.app')

@section('title', 'Add New Video')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Add New Video</h3>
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
                    <form id="video-upload-form"
                          action="{{ route('admin.admin.video-gallery.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        {{-- Album selection --}}
                        <div class="mb-4">
                            <label for="video_album_id" class="form-label fw-bold">
                                Album <span class="text-danger">*</span>
                            </label>
                            <select name="video_album_id" id="video_album_id" class="form-select" required>
                                <option value="">Select an Album</option>
                                @foreach ($albums as $id => $title)
                                    <option value="{{ $id }}" {{ old('video_album_id') == $id ? 'selected' : '' }}>
                                        {{ $title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('video_album_id')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Video source (file OR URL) --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Video Source <span class="text-danger">*</span></label>

                            <div class="row g-3">
                                {{-- Local file --}}
                                <div class="col-md-6">
                                    <input type="file"
                                           name="video"
                                           id="video_file"
                                           class="form-control"
                                           accept="video/mp4,video/mov,video/avi,video/wmv"
                                           {{ old('video_url') ? 'disabled' : '' }}>
                                    <small class="form-text text-muted">
                                        MP4, MOV, AVI, WMV – max 100 MB
                                    </small>
                                    @error('video')
                                        <span class="text-danger small d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- External URL --}}
                                <div class="col-md-6">
                                    <input type="url"
                                           name="video_url"
                                           id="video_url"
                                           class="form-control"
                                           placeholder="https://youtube.com/watch?v=…"
                                           {{ request()->hasFile('video') ? 'disabled' : '' }}
                                           value="{{ old('video_url') }}">
                                    <small class="form-text text-muted">
                                        YouTube, Vimeo or any direct video link
                                    </small>
                                    @error('video_url')
                                        <span class="text-danger small d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-text text-muted mt-2">
                                <strong>Choose one:</strong> upload a file <strong>or</strong> paste a URL.
                            </div>
                        </div>

                        {{-- Thumbnail preview (only for local file) --}}
                        <div id="thumb-preview" class="mb-4 d-none">
                            <label class="form-label fw-bold">Thumbnail Preview</label>
                            <div class="d-flex align-items-center gap-3">
                                <img id="thumb-img" src="" class="img-thumbnail" style="max-width:180px;">
                                <div>
                                    <p class="mb-0"><strong id="thumb-name"></strong></p>
                                    <small class="text-muted">Auto‑generated after upload</small>
                                </div>
                            </div>
                        </div>

                        {{-- Shared settings --}}
                        <div class="mb-4">
                            <h5 class="fw-bold">Shared Settings</h5>

                            <div class="form-check mb-3">
                                <input type="checkbox"
                                       name="status"
                                       id="status"
                                       class="form-check-input"
                                       value="1"
                                       {{ old('status') ? 'checked' : '' }}>
                                'checked' : '' }}>
                                <label class="form-check-label" for="status">Visible</label>
                                <small class="form-text text-muted d-block">
                                    Check to show the video in the front‑end gallery.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label">Base Sort Order</label>
                                <input type="number"
                                       name="sort_order"
                                       id="sort_order"
                                       class="form-control"
                                       value="{{ old('sort_order', 0) }}"
                                       min="0">
                                <small class="form-text text-muted">
                                    Higher numbers appear later.
                                </small>
                            </div>
                        </div>

                        {{-- Individual fields (title, description…) --}}
                        <div id="video-fields" class="mb-4">
                            <h5 class="fw-bold">Video Details</h5>
                            <div class="card">
                                <div class="card-body">

                                    {{-- Title EN --}}
                                    <div class="mb-3">
                                        <label for="title_en" class="form-label">Title (English)</label>
                                        <input type="text"
                                               name="title_en"
                                               id="title_en"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('title_en') }}">
                                    </div>

                                    {{-- Title AR --}}
                                    <div class="mb-3">
                                        <label for="title_ar" class="form-label">Title (Arabic)</label>
                                        <input type="text"
                                               name="title_ar"
                                               id="title_ar"
                                               class="form-control"
                                               dir="rtl"
                                               maxlength="255"
                                               value="{{ old('title_ar') }}">
                                    </div>

                                    {{-- Description EN --}}
                                    <div class="mb-3">
                                        <label for="description_en" class="form-label">Description (English)</label>
                                        <textarea name="description_en"
                                                  id="description_en"
                                                  class="form-control"
                                                  rows="3">{{ old('description_en') }}</textarea>
                                    </div>

                                    {{-- Description AR --}}
                                    <div class="mb-3">
                                        <label for="description_ar" class="form-label">Description (Arabic)</label>
                                        <textarea name="description_ar"
                                                  id="description_ar"
                                                  class="form-control"
                                                  rows="3"
                                                  dir="rtl">{{ old('description_ar') }}</textarea>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Submit / Cancel --}}
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    class="btn btn-danger"
                                    id="submit-btn">
                                <span id="submit-text">Save Video</span>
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
    // -------------------------------------------------
    // 1. Toggle file / URL inputs
    // -------------------------------------------------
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

    // -------------------------------------------------
    // 2. Show thumbnail preview for local file
    // -------------------------------------------------
    fileInput.addEventListener('change', (e) => {
        const preview = document.getElementById('thumb-preview');
        const img     = document.getElementById('thumb-img');
        const name    = document.getElementById('thumb-name');

        if (e.target.files.length) {
            const file = e.target.files[0];
            const reader = new FileReader();

            reader.onload = (ev) => {
                img.src = ev.target.result;
                name.textContent = file.name;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('d-none');
        }
    });

    // -------------------------------------------------
    // 3. Submit spinner
    // -------------------------------------------------
    document.getElementById('video-upload-form')
            .addEventListener('submit', () => {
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