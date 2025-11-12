@extends('admin.layouts.app')

@section('title', 'Video Gallery')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Video Gallery</h3>
                        <a href="{{ route('admin.admin.video-gallery.create') }}" class="btn btn-light btn-sm">
                            Add New Video
                        </a>
                    </div>
                    <div class="card-body">
                        <!-- Success Message -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Videos Table -->
                        @if ($videos->isEmpty())
                            <div class="text-center py-4">
                                <p class="text-muted">No videos found.</p>
                                <a href="{{ route('admin.admin.video-gallery.create') }}" class="btn btn-danger">Add Video Now</a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Thumbnail</th>
                                            <th scope="col">Album</th>
                                            <th scope="col">Title (EN)</th>
                                            <th scope="col">Title (AR)</th>
                                            <th scope="col">Type</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($videos as $video)
                                            <tr>
                                                <td>{{ $loop->iteration + ($videos->currentPage() - 1) * $videos->perPage() }}</td>

                                                <!-- Thumbnail -->
                                                <td>
                                                    @if ($video->thumbnail)
                                                        <img src="{{ asset($video->thumbnail) }}"
                                                             alt="Thumbnail"
                                                             class="img-thumbnail"
                                                             style="max-width: 100px; max-height: 60px; object-fit: cover;">
                                                    @elseif ($video->video_url)
                                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                                             style="width: 100px; height: 60px; font-size: 12px;">
                                                            External
                                                        </div>
                                                    @elseif ($video->video)
                                                        <div class="bg-dark text-white d-flex align-items-center justify-content-center rounded"
                                                             style="width: 100px; height: 60px; font-size: 12px;">
                                                            Local
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No Media</span>
                                                    @endif
                                                </td>

                                                <!-- Album -->
                                                <td>
                                                    {{ $video->album->album_name_en ?? $video->album->album_name_ar ?? '—' }}
                                                </td>

                                                <!-- Title EN -->
                                                <td>{{ $video->title_en ?? '-' }}</td>

                                                <!-- Title AR -->
                                                <td>{{ $video->title_ar ?? '-' }}</td>

                                                <!-- Type -->
                                                <td>
                                                    @if ($video->video_url)
                                                        <span class="badge bg-info">URL</span>
                                                    @else
                                                        <span class="badge bg-primary">File</span>
                                                    @endif
                                                </td>

                                                <!-- Status -->
                                                <td>
                                                    <span class="badge {{ $video->status ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $video->status ? 'Visible' : 'Hidden' }}
                                                    </span>
                                                </td>

                                                <!-- Actions -->
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('admin.admin.video-gallery.edit', $video->id) }}"
                                                           class="btn btn-warning btn-sm"
                                                           title="Edit Video">
                                                            Edit
                                                        </a>
                                                        <form action="{{ route('admin.admin.video-gallery.destroy', $video->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Are you sure you want to delete this video?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-danger btn-sm"
                                                                    title="Delete Video">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="mt-4">
                                {{ $videos->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection