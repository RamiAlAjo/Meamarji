@extends('admin.layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="container-fluid py-4">
    <!-- Heading Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">Edit Project</h1>
        <a href="{{ route('admin.project.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Error Handling -->
    @if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.project.update', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <!-- Titles Section -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="title_en">Title (EN) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" id="title_en"
                               class="form-control @error('title_en') is-invalid @enderror"
                               value="{{ old('title_en', $project->title_en) }}" required
                               placeholder="Enter project title in English">
                        @error('title_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="title_ar">Title (AR) <span class="text-danger">*</span></label>
                        <input type="text" name="title_ar" id="title_ar" dir="rtl"
                               class="form-control @error('title_ar') is-invalid @enderror"
                               value="{{ old('title_ar', $project->title_ar) }}" required
                               placeholder="أدخل عنوان المشروع باللغة العربية">
                        @error('title_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Current Images Section -->
                @if($project->image_path && count($project->image_path) > 0)
                <div class="mb-4">
                    <label>Current Images ({{ $project->image_count }})</label>
                    <div class="row g-2">
                        @foreach($project->image_path as $index => $image)
                        <div class="col-3 position-relative">
                            <img src="{{ asset($image) }}" class="img-thumbnail" style="height: 100px; object-fit: cover;">
                            <!-- Delete Image Button -->
                            <button type="button" class="btn btn-danger btn-sm delete-image" 
                                    data-index="{{ $index }}" data-path="{{ $image }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Add More Images -->
                <div class="mb-4">
                    <label>Add More Images (optional)</label>
                    <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror"
                           accept="image/*" multiple>
                    @error('images') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple images</small>
                </div>

                <!-- Short Description Section -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="short_description_en">Short Description (EN)</label>
                        <textarea name="short_description_en" id="short_description_en" class="form-control"
                                  rows="3" placeholder="Enter a brief description of the project (English)">{{ old('short_description_en', $project->short_description_en) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="short_description_ar">Short Description (AR)</label>
                        <textarea name="short_description_ar" id="short_description_ar" class="form-control"
                                  rows="3" dir="rtl" placeholder="أدخل وصف مختصر للمشروع (عربي)">{{ old('short_description_ar', $project->short_description_ar) }}</textarea>
                    </div>
                </div>

                <!-- Categories Section -->
                <div class="mb-4">
                    <label>Categories <span class="text-danger">*</span></label>
                    <div class="form-check">
                        @foreach($categories as $cat)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                   id="cat{{ $cat->id }}" {{ in_array($cat->id, $selectedCategories) ? 'checked' : '' }}>
                            <label class="form-check-label" for="cat{{ $cat->id }}">{{ $cat->name }}</label>
                        </div>
                        @endforeach
                    </div>
                    @error('categories') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <!-- Form Buttons -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Project
                    </button>
                    <a href="{{ route('admin.project.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('.delete-image').on('click', function () {
            const button = $(this);
            const index = button.data('index');
            const path = button.data('path');
            const col = button.closest('.col-3');

            if (!confirm('Are you sure you want to delete this image?')) {
                return;
            }

            button.prop('disabled', true).find('i').removeClass('fa-trash').addClass('fa-spinner fa-spin');

            $.ajax({
                url: '{{ route('admin.project.deleteImage', $project->id) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    index: index,
                    path: path
                },
                success: function (response) {
                    if (response.success) {
                        col.fadeOut(300, function () { $(this).remove(); });
                        toastr.success(response.message || 'Image deleted.');

                        // Optional: Update image count
                        const countLabel = $('label:contains("Current Images")');
                        const currentCount = $('.col-3').length;
                        if (currentCount === 0) {
                            countLabel.parent().remove();
                        } else {
                            countLabel.text(`Current Images (${currentCount})`);
                        }
                    } else {
                        toastr.error(response.message || 'Failed to delete image.');
                    }
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Server error.';
                    toastr.error(msg);
                },
                complete: function () {
                    button.prop('disabled', false)
                          .find('i').removeClass('fa-spinner fa-spin').addClass('fa-trash');
                }
            });
        });
    });
</script>

@endsection
