@extends('admin.layouts.app')
@section('title', 'About Section - Homepage')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <div>
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <h4 class="mb-0 d-inline">Homepage → About Section</h4>
                    </div>

                    @if(!$section)
                        <a href="{{ route('admin.about_section.create') }}" class="btn btn-primary btn-sm">
                            Create Section
                        </a>
                    @else
                        <div class="d-flex gap-2">
                            <span class="badge bg-success">Active</span>
                            <a href="{{ route('admin.about_section.edit', $section) }}" class="btn btn-outline-primary btn-sm">
                                Edit
                            </a>
                        </div>
                    @endif
                </div>

                <div class="card-body">
                    @if(!$section)
                        <div class="text-center py-5">
                            <i class="fas fa-info-circle fa-4x text-muted opacity-50 mb-4"></i>
                            <h5 class="text-muted">No About Section created yet</h5>
                            <p class="text-muted">Add content to display on the homepage.</p>
                            <a href="{{ route('admin.about_section.create') }}" class="btn btn-primary">
                                Create Now
                            </a>
                        </div>
                    @else
                        <div class="row align-items-center g-4">
                            <div class="col-md-7">
                                <h4 class="fw-semibold fst-italic text-secondary mb-3">
                                    {{ $section->title_en ?? 'About Mamarji' }}
                                </h4>
                                <p class="text-muted lh-lg">
                                    {!! nl2br(e(Str::limit($section->description_en, 400))) !!}
                                </p>
                            </div>
                            <div class="col-md-5 text-center">
                                <div class="about-image position-relative d-inline-block">
                                    <img src="{{ asset('/' . $section->image) }}"
                                         alt="About Mamarji"
                                         class="img-fluid rounded shadow-sm border border-success-subtle"
                                         style="max-height: 280px; object-fit: cover;">
                                </div>
                                <div class="text-end mt-3">
                                    <a href="{{ $section->link_url ?? '#' }}"
                                       class="text-success fst-italic fw-semibold small">
                                        {{ $section->link_text_en }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.about_section.edit', $section) }}" class="btn btn-primary">
                                Edit Section
                            </a>
                            <form action="{{ route('admin.about_section.destroy', $section) }}" method="POST"
                                  onsubmit="return confirm('Delete this section permanently?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection