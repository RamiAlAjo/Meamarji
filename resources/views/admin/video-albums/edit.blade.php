@extends('admin.layouts.app')

@section('title', 'Edit Video Album')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Video Album</h1>
        <a href="{{ route('admin.admin.video-albums.index') }}" class="btn btn-secondary">
            Back to Albums
        </a>
    </div>

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Update Album Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.admin.video-albums.update', $videoAlbum) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Current Cover Preview -->
                @if($videoAlbum->cover_image)
                    <div class="mb-3">
                        <label class="form-label">Current Cover</label>
                        <div>
                            <img src="{{ asset($videoAlbum->cover_image) }}"
                                 alt="Current cover"
                                 class="rounded img-thumbnail"
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                    </div>
                @endif

                <!-- New Cover Image -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cover_image" class="form-label">Replace Cover Image</label>
                        <input type="file"
                               class="form-control @error('cover_image') is-invalid @enderror"
                               id="cover_image"
                               name="cover_image"
                               accept="image/*">
                        <small class="form-text text-muted">Leave empty to keep current. Max 2MB.</small>
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- English Fields -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="album_name_en" class="form-label">Album Name (English) <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('album_name_en') is-invalid @enderror"
                               id="album_name_en"
                               name="album_name_en"
                               value="{{ old('album_name_en', $videoAlbum->album_name_en) }}"
                               required>
                        @error('album_name_en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="album_description_en" class="form-label">Description (English)</label>
                        <textarea class="form-control @error('album_description_en') is-invalid @enderror"
                                  id="album_description_en"
                                  name="album_description_en"
                                  rows="3">{{ old('album_description_en', $videoAlbum->album_description_en) }}</textarea>
                        @error('album_description_en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Arabic Fields -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="album_name_ar" class="form-label">اسم الألبوم (العربية) <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('album_name_ar') is-invalid @enderror"
                               id="album_name_ar"
                               name="album_name_ar"
                               value="{{ old('album_name_ar', $videoAlbum->album_name_ar) }}"
                               dir="rtl"
                               required>
                        @error('album_name_ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="album_description_ar" class="form-label">الوصف (العربية)</label>
                        <textarea class="form-control @error('album_description_ar') is-invalid @enderror"
                                  id="album_description_ar"
                                  name="album_description_ar"
                                  rows="3"
                                  dir="rtl">{{ old('album_description_ar', $videoAlbum->album_description_ar) }}</textarea>
                        @error('album_description_ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4"> 
                    <div class="col-12">
                        <button type="submit" class="btn btn-success">
                            Update Album
                        </button>
                        <a href="{{ route('admin.admin.video-albums.index') }}" class="btn btn-secondary ms-2">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection