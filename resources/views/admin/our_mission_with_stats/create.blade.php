@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-xl-10 col-lg-12 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-plus-circle me-2"></i>
                    <h4 class="mb-0">Create New Mission & Stats</h4>
                </div>
                <a href="{{ route('admin.our_mission.index') }}" class="btn btn-sm btn-outline-secondary">
                    Back
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.our_mission.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-4" id="missionTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#mission" type="button">Mission</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#images" type="button">Images</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stats" type="button">Statistics</button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!-- Mission Tab -->
                        <div class="tab-pane fade show active" id="mission">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Title (EN)</label>
                                    <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}">
                                    @error('title_en') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Title (AR)</label>
                                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar') }}">
                                    @error('title_ar') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <label class="form-label">Subtitle (EN)</label>
                                    <input type="text" name="subtitle_en" class="form-control" value="{{ old('subtitle_en') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subtitle (AR)</label>
                                    <input type="text" name="subtitle_ar" class="form-control" value="{{ old('subtitle_ar') }}">
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="form-label">Description (EN)</label>
                                <textarea name="description_en" class="form-control" rows="4">{{ old('description_en') }}</textarea>
                            </div>

                            <div class="mt-3">
                                <label class="form-label">Description (AR)</label>
                                <textarea name="description_ar" class="form-control" rows="4">{{ old('description_ar') }}</textarea>
                            </div>
                        </div>

                        <!-- Images Tab -->
                        <div class="tab-pane fade" id="images">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Left Image</label>
                                    <input type="file" name="image_left" class="form-control" accept="image/*">
                                    @error('image_left') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Right Image</label>
                                    <input type="file" name="image_right" class="form-control" accept="image/*">
                                    @error('image_right') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Stats Tab -->
                        <div class="tab-pane fade" id="stats">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Years of Experience</label>
                                    <input type="number" name="years" class="form-control" value="{{ old('years', 10) }}" min="0">
                                    @error('years') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div id="stats-container">
                                @php $stats = old('stats', [[]]); @endphp
                                @foreach($stats as $i => $stat)
                                    <div class="row g-3 mb-3 stats-row align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label">Value</label>
                                            <input type="number" name="stats[{{ $i }}][value]" class="form-control"
                                                   value="{{ old("stats.$i.value", $stat['value'] ?? '') }}" placeholder="150">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Title (EN)</label>
                                            <input type="text" name="stats[{{ $i }}][en]" class="form-control"
                                                   value="{{ old("stats.$i.en", $stat['en'] ?? '') }}" placeholder="Projects Done">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Title (AR)</label>
                                            <input type="text" name="stats[{{ $i }}][ar]" class="form-control"
                                                   value="{{ old("stats.$i.ar", $stat['ar'] ?? '') }}" placeholder="مشاريع منجزة">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.stats-row').remove()">
                                                Trash
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-success btn-sm mt-2" onclick="addStatRow()">
                                Add Statistic
                            </button>
                            <small class="text-muted d-block mt-1">Max 4 stats</small>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Create Mission</button>
                        <a href="{{ route('admin.our_mission.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function addStatRow() {
    const container = document.getElementById('stats-container');
    const count = container.querySelectorAll('.stats-row').length;
    if (count >= 4) return alert('Maximum 4 statistics allowed.');

    const row = document.createElement('div');
    row.className = 'row g-3 mb-3 stats-row align-items-end';
    row.innerHTML = `
        <div class="col-md-3">
            <label class="form-label">Value</label>
            <input type="number" name="stats[${count}][value]" class="form-control" placeholder="150">
        </div>
        <div class="col-md-4">
            <label class="form-label">Title (EN)</label>
            <input type="text" name="stats[${count}][en]" class="form-control" placeholder="Projects Done">
        </div>
        <div class="col-md-4">
            <label class="form-label">Title (AR)</label>
            <input type="text" name="stats[${count}][ar]" class="form-control" placeholder="مشاريع منجزة">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.stats-row').remove()">Trash</button>
        </div>
    `;
    container.appendChild(row);
}
</script>
@endsection