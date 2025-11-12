@extends('admin.layouts.app')

@section('title', 'About Banner Section')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">About Banner Section</h1>

        <div>
            @if($banner)
                <a href="{{ route('admin.about_banner_section.edit', $banner->id) }}" class="btn btn-primary btn-sm">
                    Edit Section
                </a>
            @else
                <a href="{{ route('admin.about_banner_section.create') }}" class="btn btn-success btn-sm">
                    Create
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($banner)
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Current Content</h5>

                {{-- Title --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">Title (English):</p>
                        <p class="fw-semibold">{{ $banner->title_en ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">Title (Arabic):</p>
                        <p class="fw-semibold">{{ $banner->title_ar ?? '—' }}</p>
                    </div>
                </div>

                {{-- Highlight Text (e.g. "Dream Project") --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">Highlight Text (English):</p>
                        <p class="fw-semibold text-primary">
                            {{ $banner->highlight_en ?? '—' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">Highlight Text (Arabic):</p>
                        <p class="fw-semibold" dir="rtl">
                            {{ $banner->highlight_ar ?? '—' }}
                        </p>
                    </div>
                </div>

                {{-- Button Text --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">Button Text (English):</p>
                        <p class="fw-semibold">{{ $banner->button_text_en ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">Button Text (Arabic):</p>
                        <p class="fw-semibold" dir="rtl">{{ $banner->button_text_ar ?? '—' }}</p>
                    </div>
                </div>

                {{-- Button Link --}}
                <div class="mb-3">
                    <p class="mb-1 text-muted">Button Link:</p>
                    <p class="fw-semibold">
                        <a href="{{ $banner->button_link }}" target="_blank" class="text-decoration-underline">
                            {{ $banner->button_link ?? '—' }}
                        </a>
                    </p>
                </div>

                {{-- Background Image --}}
                <div class="mb-3">
                    <p class="mb-1 text-muted">Background Image:</p>
                    @if($banner->background_image)
                        <div class="position-relative">
                            <img src="{{ asset($banner->background_image) }}" 
                                 alt="Banner Background" 
                                 class="img-fluid rounded shadow-sm" 
                                 style="max-height: 300px; object-fit: cover; width: 100%;">
                            <small class="text-muted d-block mt-1">
                                Path: {{ $banner->background_image }}
                            </small>
                        </div>
                    @else
                        <p class="text-muted">No background image uploaded.</p>
                    @endif
                </div>

                {{-- Preview (Optional) --}}
                <div class="mt-4 p-4 bg-dark text-white rounded" style="background-image: url('{{ asset($banner->background_image ?? '') }}'); background-size: cover; background-position: center; min-height: 200px;">
                    <div class="text-center py-5">
                        <h2 class="display-6 fw-bold">
                            <span class="d-block">{{ $banner->title_en ?? 'Title' }}</span>
                            <span style="background: linear-gradient(135deg, #00c6ff, #0072ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                {{ $banner->highlight_en ?? 'Dream Project' }}
                            </span>
                        </h2>
                        <a href="{{ $banner->button_link ?? '#' }}" class="btn btn-light mt-3">
                            {{ $banner->button_text_en ?? 'Contact Us' }}
                        </a>
                    </div>
                </div>
                <small class="text-muted d-block mt-2 text-center">Live Preview (English)</small>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center">
            No About Banner Section found.
            <a href="{{ route('admin.about_banner_section.create') }}" class="btn btn-success btn-sm mt-2">
                Create Now
            </a>
        </div>
    @endif
</div>
@endsection