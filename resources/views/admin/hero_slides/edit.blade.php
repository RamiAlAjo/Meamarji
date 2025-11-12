@extends('admin.layouts.app')
@section('title', 'Edit Hero Slide')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Edit Hero Slide</h2>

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

    <form action="{{ route('admin.hero_slides.update', $heroSlide->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <ul class="nav nav-tabs mb-3" id="langTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="en-tab" data-bs-toggle="tab" data-bs-target="#en" type="button" role="tab">EN</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="ar-tab" data-bs-toggle="tab" data-bs-target="#ar" type="button" role="tab">AR</button>
            </li>
        </ul>

        <div class="tab-content mb-3" id="langTabsContent">
            <div class="tab-pane fade show active" id="en" role="tabpanel">
                <div class="mb-3">
                    <label for="title_en" class="form-label">Title (EN)</label>
                    <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en', $heroSlide->title_en) }}" required>
                </div>
                <div class="mb-3">
                    <label for="subtitle_en" class="form-label">Subtitle (EN)</label>
                    <input type="text" name="subtitle_en" id="subtitle_en" class="form-control" value="{{ old('subtitle_en', $heroSlide->subtitle_en) }}">
                </div>
                <div class="mb-3">
                    <label for="description_en" class="form-label">Description (EN)</label>
                    <textarea name="description_en" id="description_en" class="form-control">{{ old('description_en', $heroSlide->description_en) }}</textarea>
                </div>
            </div>

            <div class="tab-pane fade" id="ar" role="tabpanel">
                <div class="mb-3">
                    <label for="title_ar" class="form-label">Title (AR)</label>
                    <input type="text" name="title_ar" id="title_ar" class="form-control text-end" value="{{ old('title_ar', $heroSlide->title_ar) }}" dir="rtl" required>
                </div>
                <div class="mb-3">
                    <label for="subtitle_ar" class="form-label">Subtitle (AR)</label>
                    <input type="text" name="subtitle_ar" id="subtitle_ar" class="form-control text-end" value="{{ old('subtitle_ar', $heroSlide->subtitle_ar) }}" dir="rtl">
                </div>
                <div class="mb-3">
                    <label for="description_ar" class="form-label">Description (AR)</label>
                    <textarea name="description_ar" id="description_ar" class="form-control text-end" dir="rtl">{{ old('description_ar', $heroSlide->description_ar) }}</textarea>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="image" class="form-label">Slide Image</label>
                <input type="file" name="image" id="image" class="form-control">
                @if($heroSlide->image_path)
                    <img src="{{ asset($heroSlide->image_path) }}" alt="Slide Image" class="img-thumbnail mt-2" width="150">
                @endif
            </div>
            <div class="col-md-2">
                <label for="order" class="form-label">Order</label>
                <input type="number" name="order" id="order" class="form-control" value="{{ old('order', $heroSlide->order) }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $heroSlide->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Update Hero Slide
        </button>
    </form>
</div>

<!-- Summernote Scripts -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
<script>
    $(document).ready(function () {
        $('#description_en').summernote({
            height: 200,
            lang: 'en-US',
            direction: 'ltr',
            placeholder: 'Write here...'
        });
        $('#description_ar').summernote({
            height: 200,
            lang: 'ar-AR',
            direction: 'rtl',
            placeholder: 'اكتب هنا...'
        });
    });
</script>
@endsection
