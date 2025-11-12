@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">About Us Section</h4>
        @if(!$about)
            <a href="{{ route('admin.about_us.create') }}" class="btn btn-primary btn-sm">
                Create
            </a>
        @else
            <a href="{{ route('admin.about_us.edit', $about) }}" class="btn btn-outline-primary btn-sm">
                Edit
            </a>
        @endif
    </div>

    <div class="card-body">
        @if(!$about)
            <div class="text-center py-5 text-muted">
                <i class="fas fa-info-circle fa-3x mb-3"></i>
                <p>No About Us section created yet.</p>
                <a href="{{ route('admin.about_us.create') }}" class="btn btn-primary">
                    Create Now
                </a>
            </div>
        @else
            <!-- Image -->
            @if($about->image)
                <img src="{{ asset('/' . $about->image) }}"
                     class="img-fluid rounded shadow-sm mb-3"
                     style="max-height: 200px; object-fit: cover;">
            @endif

            <!-- Title & Subtitle -->
            <h5 class="fw-bold">{{ $about->title_en ?? '—' }}</h5>
            @if($about->title_ar)
                <p class="text-muted small">{{ $about->title_ar }}</p>
            @endif

            @if($about->subtitle_en || $about->subtitle_ar)
                <p class="text-success fst-italic">
                    {{ $about->subtitle_en ?? $about->subtitle_ar }}
                </p>
            @endif

            <!-- Description -->
            <p class="text-muted small">{!! nl2br(e(Str::limit($about->description_en ?? $about->description_ar, 200))) !!}</p>

            <!-- Skills -->
            @if($about->skills && count($about->skills))
                <hr>
                <h6 class="fw-semibold mb-3">Skills</h6>
                <div class="row g-3">
                    @foreach($about->skills as $skill)
                        <div class="col-md-4">
                            <div class="small fw-semibold d-flex justify-content-between mb-1">
                                <span>{{ $skill['name_en'] ?? '—' }}</span>
                                <span>{{ $skill['percentage'] }}%</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success"
                                     style="width: {{ $skill['percentage'] }}%"
                                     role="progressbar">
                                </div>
                            </div>
                            @if(!empty($skill['name_ar']))
                                <small class="text-muted d-block text-end">{{ $skill['name_ar'] }}</small>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Actions -->
            <div class="mt-4 d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.about_us.edit', $about) }}" class="btn btn-primary btn-sm">
                    Edit
                </a>
                <form action="{{ route('admin.about_us.destroy', $about) }}" method="POST"
                      onsubmit="return confirm('Delete this section?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        Delete
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection