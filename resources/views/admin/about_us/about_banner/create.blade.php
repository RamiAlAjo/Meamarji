@extends('admin.layouts.app')

@section('title', isset($banner) ? 'Edit About Banner Section' : 'Create About Banner Section')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">{{ isset($banner) ? 'Edit' : 'Create' }} About Banner Section</h1>
        <a href="{{ route('admin.about_banner_section.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form 
                action="{{ isset($banner) ? route('admin.about_banner_section.update', $banner->id) : route('admin.about_banner_section.store') }}" 
                method="POST" 
                enctype="multipart/form-data"
            >
                @csrf
                @if(isset($banner))
                    @method('PUT')
                @endif

                {{-- Title --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="title_en" class="form-label fw-semibold">Title (English)</label>
                        <input 
                            type="text" 
                            name="title_en" 
                            id="title_en" 
                            class="form-control" 
                            value="{{ old('title_en', $banner->title_en ?? '') }}"
                            placeholder="Let's Start Your New"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="title_ar" class="form-label fw-semibold">Title (Arabic)</label>
                        <input 
                            type="text" 
                            name="title_ar" 
                            id="title_ar" 
                            class="form-control" 
                            dir="rtl"
                            value="{{ old('title_ar', $banner->title_ar ?? '') }}"
                            placeholder="لنبدأ مشروعك الجديد"
                        >
                    </div>
                </div>

                {{-- Highlight Text (e.g. "Dream Project") --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="highlight_en" class="form-label fw-semibold">
                            Highlight Text (English) <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="highlight_en" 
                            id="highlight_en" 
                            class="form-control" 
                            value="{{ old('highlight_en', $banner->highlight_en ?? '') }}"
                            placeholder="Dream Project"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="highlight_ar" class="form-label fw-semibold">Highlight Text (Arabic)</label>
                        <input 
                            type="text" 
                            name="highlight_ar" 
                            id="highlight_ar" 
                            class="form-control" 
                            dir="rtl"
                            value="{{ old('highlight_ar', $banner->highlight_ar ?? '') }}"
                            placeholder="مشروع الأحلام"
                        >
                    </div>
                </div>

                {{-- Button Text --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="button_text_en" class="form-label fw-semibold">Button Text (English)</label>
                        <input 
                            type="text" 
                            name="button_text_en" 
                            id="button_text_en" 
                            class="form-control" 
                            value="{{ old('button_text_en', $banner->button_text_en ?? '') }}"
                            placeholder="Contact Us Now"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="button_text_ar" class="form-label fw-semibold">Button Text (Arabic)</label>
                        <input 
                            type="text" 
                            name="button_text_ar" 
                            id="button_text_ar" 
                            class="form-control" 
                            dir="rtl"
                            value="{{ old('button_text_ar', $banner->button_text_ar ?? '') }}"
                            placeholder="تواصل معنا الآن"
                        >
                    </div>
                </div>

                {{-- Button Link --}}
                <div class="mb-3">
                    <label for="button_link" class="form-label fw-semibold">Button Link</label>
                    <input 
                        type="text" 
                        name="button_link" 
                        id="button_link" 
                        class="form-control" 
                        value="{{ old('button_link', $banner->button_link ?? '') }}"
                        placeholder="#contact"
                    >
                </div>

                {{-- Background Image --}}
                <div class="mb-3">
                    <label for="background_image" class="form-label fw-semibold">
                        Background Image 
                        @if(!isset($banner)) <span class="text-danger">*</span> @endif
                    </label>
                    <input 
                        type="file" 
                        name="background_image" 
                        id="background_image" 
                        class="form-control"
                        accept="image/*"
                        {{ !isset($banner) ? 'required' : '' }}
                    >

                    @if(isset($banner) && $banner->background_image)
                        <div class="mt-3">
                            <p class="text-muted mb-1">Current Image:</p>
                            <img src="{{ asset($banner->background_image) }}" 
                                 alt="Banner Background" 
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 250px; object-fit: cover;">
                        </div>
                    @endif
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        {{ isset($banner) ? 'Update' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection