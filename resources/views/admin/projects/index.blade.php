{{-- resources/views/admin/projects/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Projects')

@section('content')
<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 mb-0">Projects</h1>
        <a href="{{ route('admin.project.create') }}" class="btn btn-success">
            Add New Project
        </a>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Projects Grid -->
    <div class="row g-4">
        @forelse($projects as $project)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow">
                    
              <!-- Carousel -->
<div id="carousel-{{ $project->id }}" class="carousel slide" data-bs-ride="false">
    <div class="carousel-inner" style="height: 200px;">
        @forelse($project->image_path as $index => $image)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <img src="{{ asset($image) }}"
                     class="d-block w-100 h-100"
                     style="object-fit: cover;"
                     alt="{{ $project->title }} - Image {{ $index + 1 }}">
            </div>
        @empty
            <div class="carousel-item active">
                <div class="bg-light d-flex align-items-center justify-content-center h-100">
                    <i class="fas fa-image fa-3x text-muted"></i>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Controls & Indicators (only if >1 image) -->
    @if($project->image_count > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $project->id }}" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $project->id }}" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

        <div class="carousel-indicators position-absolute bottom-0 start-50 translate-middle-x" style="bottom: 8px;">
            @foreach($project->image_path as $i => $img)
                <button type="button"
                        data-bs-target="#carousel-{{ $project->id }}"
                        data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}"
                        aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                        aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
        </div>
    @endif

    <!-- Image Count Badge -->
    @if($project->image_count > 1)
        <div class="position-absolute top-0 end-0 m-2">
            <span class="badge bg-primary rounded-pill shadow-sm">
                {{ $project->image_count }}
            </span>
        </div>
    @endif
</div>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2">
                            {{ $project->title }}
                        </h5>

                        <!-- Categories -->
                        @if($project->categories->isNotEmpty())
                            <div class="mb-3">
                                @foreach($project->categories as $cat)
                                    <span class="badge bg-secondary text-white me-1 mb-1 small">
                                        {{ $cat->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('admin.project.edit', $project) }}"
                               class="btn btn-sm btn-warning flex-fill">
                                Edit
                            </a>

                            <form action="{{ route('admin.project.destroy', $project) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this project and all its images permanently?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-danger flex-fill">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted fs-5">No projects found.</p>
                    <a href="{{ route('admin.project.create') }}" class="btn btn-primary">
                        Create Your First Project
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($projects->hasPages())
        <div class="mt-5 d-flex justify-content-center">
            {{ $projects->links() }}
        </div>
    @endif
</div>
@endsection