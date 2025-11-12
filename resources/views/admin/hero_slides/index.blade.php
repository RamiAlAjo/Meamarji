@extends('admin.layouts.app')
@section('content')

@section('title', 'Hero Slides')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Hero Slides</h2>
        <a href="{{ route('admin.hero_slides.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add New Slide
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($slides->isEmpty())
        <div class="alert alert-warning text-center">
            No hero slides found. Click <strong>"Add New Slide"</strong> to create one.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title (EN)</th>
                        <th>Title (AR)</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($slides as $slide)
                        <tr>
                            <td>{{ $slide->id }}</td>
                            <td>
                                @if ($slide->image_path)
                                    <img src="{{ asset('/' . $slide->image_path) }}" 
                                         alt="Slide Image" 
                                         class="rounded" 
                                         style="width: 120px; height: 70px; object-fit: cover;">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $slide->title_en }}</td>
                            <td dir="rtl">{{ $slide->title_ar }}</td>
                            <td>{{ $slide->order ?? '-' }}</td>
                            <td>
                                @if ($slide->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.hero_slides.edit', $slide->id) }}" 
                                   class="btn btn-sm btn-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.hero_slides.destroy', $slide->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this slide?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>


@endsection