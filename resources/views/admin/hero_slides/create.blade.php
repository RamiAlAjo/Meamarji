@extends('admin.layouts.app')
@section('title', 'Add New Hero Slide')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Add New Hero Slide</h2>

    <a href="{{ route('admin.hero_slides.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some errors with your submission:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.hero_slides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Tabs for EN / AR -->
        <ul class="nav nav-tabs mb-3" id="langTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="en-tab" data-bs-toggle="tab" data-bs-target="#en" type="button" role="tab">English</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="ar-tab" data-bs-toggle="tab" data-bs-target="#ar" type="button" role="tab">Arabic</button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- English Tab -->
            <div class="tab-pane fade show active" id="en" role="tabpanel">
                <div class="mb-3">
                    <label for="title_en" class="form-label">Title (EN)</label>
                    <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en') }}" required>
                </div>
                <div class="mb-3">
                    <label for="subtitle_en" class="form-label">Subtitle (EN)</label>
                    <input type="text" name="subtitle_en" id="subtitle_en" class="form-control" value="{{ old('subtitle_en') }}">
                </div>
                <div class="mb-3">
                    <label for="description_en" class="form-label">Description (EN)</label>
                    <textarea name="description_en" id="description_en" class="form-control summernote">{{ old('description_en') }}</textarea>
                </div>
            </div>

            <!-- Arabic Tab -->
            <div class="tab-pane fade" id="ar" role="tabpanel">
                <div class="mb-3">
                    <label for="title_ar" class="form-label">Title (AR)</label>
                    <input type="text" name="title_ar" id="title_ar" class="form-control text-end" value="{{ old('title_ar') }}" required dir="rtl">
                </div>
                <div class="mb-3">
                    <label for="subtitle_ar" class="form-label">Subtitle (AR)</label>
                    <input type="text" name="subtitle_ar" id="subtitle_ar" class="form-control text-end" value="{{ old('subtitle_ar') }}" dir="rtl">
                </div>
                <div class="mb-3">
                    <label for="description_ar" class="form-label">Description (AR)</label>
                    <textarea name="description_ar" id="description_ar" class="form-control summernote text-end" dir="rtl">{{ old('description_ar') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Other fields -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="image" class="form-label">Slide Image</label>
                <input type="file" name="image" id="image" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label for="order" class="form-label">Order</label>
                <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 1) }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Save Hero Slide
        </button>
    </form>
</div>

<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 200,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['codeview', 'help']]
        ],
        direction: 'ltr' // default LTR
    });

    // Force RTL for Arabic editor
    $('#description_ar').on('summernote.init', function() {
        $(this).next('.note-editor').find('.note-editable').attr('dir', 'rtl').addClass('text-end');
    });
});
</script>
@endsection
