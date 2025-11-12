{{-- resources/views/admin/homepage/about_section/create.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Create About Section – Homepage')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Create About Section</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.about_section.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Title -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Title (EN)</label>
                                <input type="text" name="title_en" class="form-control"
                                       value="{{ old('title_en') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Title (AR)</label>
                                <input type="text" name="title_ar" class="form-control"
                                       value="{{ old('title_ar') }}">
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description (EN) <span class="text-danger">*</span></label>
                            <textarea name="description_en" class="form-control" rows="6" required>{{ old('description_en') }}</textarea>
                            @error('description_en') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (AR)</label>
                            <textarea name="description_ar" class="form-control" rows="6">{{ old('description_ar') }}</textarea>
                        </div>

                        <!-- Image -->
                        <div class="mb-3">
                            <label class="form-label">Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                            @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Link -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Link Text (EN)</label>
                                <input type="text" name="link_text_en" class="form-control"
                                       value="{{ old('link_text_en', 'View More') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Link Text (AR)</label>
                                <input type="text" name="link_text_ar" class="form-control"
                                       value="{{ old('link_text_ar', 'عرض المزيد') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Link URL</label>
                                <input type="url" name="link_url" class="form-control"
                                       value="{{ old('link_url') }}" placeholder="https://example.com">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Section</button>
                            <a href="{{ route('admin.about_section.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection