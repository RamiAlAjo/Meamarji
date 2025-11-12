{{-- resources/views/admin/our_mission_with_stats/index.blade.php --}}
@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-xl-10 col-lg-12 mx-auto">
        <div class="card shadow-sm border-0">
            <!-- Header -->
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <i class="fas fa-bullseye text-primary me-2"></i>
                    <h4 class="mb-0 d-inline">Our Mission & Statistics</h4>
                </div>

                @if(!$mission)
                    <a href="{{ route('admin.our_mission.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Create Mission
                    </a>
                @else
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success text-white">
                            <i class="fas fa-check me-1"></i> Active
                        </span>
                        <a href="{{ route('admin.our_mission.edit', $mission) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                @endif
            </div>

            <!-- Body -->
            <div class="card-body p-4">
                @if(!$mission)
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-bullseye fa-4x text-muted opacity-50"></i>
                        </div>
                        <h5 class="text-muted mb-3">No mission created yet</h5>
                        <p class="text-muted mb-4">Add your mission statement and key statistics to showcase your experience.</p>
                        <a href="{{ route('admin.our_mission.create') }}" class="btn btn-primary px-4">
                            <i class="fas fa-plus me-2"></i> Create Mission
                        </a>
                    </div>
                @else
                    <!-- Mission Display -->
                    <div class="row g-4">
                        <!-- Left: Image + Text -->
                        <div class="col-lg-6">
                            <div class="h-100 d-flex flex-column">
                                @if($mission->image_left)
                                    <img src="{{ asset('/' . $mission->image_left) }}"
                                         class="img-fluid rounded shadow-sm mb-3"
                                         style="max-height: 260px; object-fit: cover;">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center mb-3"
                                         style="height: 260px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif

                                <div class="mt-auto">
                                    <h5 class="fw-bold text-dark mb-1">
                                        {{ $mission->title_en ?? '—' }}
                                    </h5>
                                    @if($mission->title_ar)
                                        <p class="text-muted small mb-2">{{ $mission->title_ar }}</p>
                                    @endif

                                    @if($mission->subtitle_en || $mission->subtitle_ar)
                                        <p class="text-primary fw-medium mb-2">
                                            {{ $mission->subtitle_en ?? $mission->subtitle_ar }}
                                        </p>
                                    @endif

                                    <p class="text-muted small lh-sm">
                                        {!! nl2br(e(Str::limit($mission->description_en ?? $mission->description_ar, 180))) !!}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Image + Stats -->
                        <div class="col-lg-6">
                            <div class="h-100 d-flex flex-column">
                                @if($mission->image_right)
                                    <img src="{{ asset('/' . $mission->image_right) }}"
                                         class="img-fluid rounded shadow-sm mb-3"
                                         style="max-height: 260px; object-fit: cover;">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center mb-3"
                                         style="height: 260px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif

                                <!-- Years of Experience -->
                                <div class="text-center mb-4 p-3 bg-gradient-primary text-white rounded shadow-sm">
                                    <div class="display-5 fw-bold mb-1">{{ $mission->years ?? 0 }}</div>
                                    <div class="small opacity-90">Years of Experience</div>
                                </div>

                                <!-- Stats Grid -->
                                @php $stats = $mission->stats ?? []; @endphp
                                @if(!empty($stats))
                                    <div class="row g-3">
                                        @foreach($stats as $stat)
                                            <div class="col-6">
                                                <div class="text-center p-3 bg-light rounded shadow-sm border">
                                                    <div class="display-6 fw-bold text-primary mb-1">
                                                        {{ $stat['value'] ?? 0 }}
                                                    </div>
                                                    <div class="small text-dark fw-medium">
                                                        {{ $stat['en'] ?? '—' }}
                                                    </div>
                                                    @if(!empty($stat['ar']))
                                                        <div class="text-muted x-small mt-1">
                                                            {{ $stat['ar'] }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-center text-muted small mt-3">No statistics added.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <hr class="my-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.our_mission.edit', $mission) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i> Edit Mission
                        </a>

                        <form action="{{ route('admin.our_mission.destroy', $mission) }}" method="POST"
                              onsubmit="return confirm('Permanently delete this mission? This cannot be undone.')"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash me-2"></i> Delete
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection