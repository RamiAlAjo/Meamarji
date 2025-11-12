{{-- resources/views/admin/homepage/about_section/edit.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Edit About Section – Homepage')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Edit About Section</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.about_section.update', $section) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Title (EN)</label>
                                <input type="text" name="title_en" class="form-control"
                                       value="{{ old('title_en', $section->title_en) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Title (AR)</label>
                                <input type="text" name="title_ar" class="form-control"
                                       value="{{ old('title_ar', $section->title_ar) }}">
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description (EN) <span class="text-danger">*</span></label>
                            <textarea name="description_en" class="form-control" rows="6" required>{{ old('description_en', $section->description_en) }}</textarea>
                            @error('description_en') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (AR)</label>
                            <textarea name="description_ar" class="form-control" rows="6">{{ old('description_ar', $section->description_ar) }}</textarea>
                        </div>

                        <!-- Image -->
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @if($section->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $section->image) }}"
                                         class="img-fluid rounded shadow-sm" style="max-height:120px;">
                                    <small class="text-muted d-block">Current image</small>
                                </div>
                            @endif
                            @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Link -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Link Text (EN)</label>
                                <input type="text" name="link_text_en" class="form-control"
                                       value="{{ old('link_text_en', $section->link_text_en) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Link Text (AR)</label>
                                <input type="text" name="link_text_ar" class="form-control"
                                       value="{{ old('link_text_ar', $section->link_text_ar) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Link URL</label>
                                <input type="url" name="link_url" class="form-control"
                                       value="{{ old('link_url', $section->link_url) }}" placeholder="https://example.com">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Section</button>
                            <a href="{{ route('admin.about_section.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection