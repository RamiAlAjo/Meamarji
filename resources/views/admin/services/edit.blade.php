@extends('admin.layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="container-fluid py-4">

    <h2 class="h4 mb-4">Edit Service</h2>

    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row g-4">
            <!-- English -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-light">English</div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Title (EN) <span class="text-danger">*</span></label>
                            <input type="text" name="title_en"
                                   class="form-control @error('title_en') is-invalid @enderror"
                                   value="{{ old('title_en', $service->title_en) }}" required>
                            @error('title_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description (EN) <span class="text-danger">*</span></label>
                            <textarea name="description_en" rows="5"
                                      class="form-control @error('description_en') is-invalid @enderror"
                                      required>{{ old('description_en', $service->description_en) }}</textarea>
                            @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Arabic -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-light">Arabic</div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Title (AR) <span class="text-danger">*</span></label>
                            <input type="text" name="title_ar"
                                   class="form-control @error('title_ar') is-invalid @enderror"
                                   value="{{ old('title_ar', $service->title_ar) }}" required>
                            @error('title_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description (AR) <span class="text-danger">*</span></label>
                            <textarea name="description_ar" rows="5"
                                      class="form-control @error('description_ar') is-invalid @enderror"
                                      required>{{ old('description_ar', $service->description_ar) }}</textarea>
                            @error('description_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Icon (Bootstrap Icons) <span class="text-danger">*</span></label>
                    <input type="text" name="icon"
                           class="form-control @error('icon') is-invalid @enderror"
                           value="{{ old('icon', $service->icon) }}" required>
                    @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">
                        <a href="https://icons.getbootstrap.com" target="_blank">Browse Icons</a>
                    </small>
                </div>
            </div>

            {{-- <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}"
                             alt="Current" class="img-thumbnail" style="max-height:120px;">
                        <div class="form-text">Leave blank to keep current image.</div>
                    @else
                        <em class="text-muted">No image</em>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Change Image (Optional)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                           accept="image/*">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div> --}}
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   id="is_active" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Highlight as Active</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Service
            </button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection