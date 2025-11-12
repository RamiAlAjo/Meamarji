@extends('admin.layouts.app')
@section('title', $about->exists ? 'Edit About Us' : 'Create About Us')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">{{ $about->exists ? 'Edit' : 'Create' }} About Us Section</h4>
        <a href="{{ route('admin.about_us.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="card-body">
        <form 
            action="{{ $about->exists ? route('admin.about_us.update', $about) : route('admin.about_us.store') }}" 
            method="POST" 
            enctype="multipart/form-data">
            @csrf
            @if($about->exists) @method('PUT') @endif

            {{-- Title --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Title (EN)</label>
                    <input type="text" name="title_en" class="form-control"
                           value="{{ old('title_en', $about->title_en) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Title (AR)</label>
                    <input type="text" name="title_ar" class="form-control"
                           value="{{ old('title_ar', $about->title_ar) }}">
                </div>
            </div>

            {{-- Subtitle --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Subtitle (EN)</label>
                    <input type="text" name="subtitle_en" class="form-control"
                           value="{{ old('subtitle_en', $about->subtitle_en) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subtitle (AR)</label>
                    <input type="text" name="subtitle_ar" class="form-control"
                           value="{{ old('subtitle_ar', $about->subtitle_ar) }}">
                </div>
            </div>

            
            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Description (EN)</label>
                <textarea name="description_en" class="form-control" rows="4">{{ old('description_en', $about->description_en) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Description (AR)</label>
                <textarea name="description_ar" class="form-control" rows="4">{{ old('description_ar', $about->description_ar) }}</textarea>
            </div>

            {{-- Image --}}
            <div class="mb-3">
                <label class="form-label">
                    Image 
                    @if(!$about->exists) <span class="text-danger">*</span> @endif
                </label>

                @if($about->image)
                    <div class="mb-2">
                        <img src="{{ asset($about->image) }}" class="img-thumbnail" style="max-height:120px;">
                        <small class="text-muted d-block">Current image (leave empty to keep)</small>
                    </div>
                @endif

                <input type="file" name="image" class="form-control" accept="image/*"
                       {{ !$about->exists ? 'required' : '' }}>
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Skills --}}
            <div class="mb-4">
                <h5 class="mb-3">
                    Skills <small class="text-muted">(max 3 – first one required)</small>
                </h5>

                <div id="skills-container">
                    @php
                        $skills = old('skills') ?? ($about->skills ?? []);
                        $skills = is_array($skills) ? $skills : [];
                        $skills = array_pad($skills, 3, []); // always show 3 rows
                    @endphp

                    @foreach($skills as $i => $skill)
                        <div class="border p-3 rounded mb-3 skill-item {{ $i === 0 ? 'border-primary' : 'bg-light' }}">
                            <div class="row g-3 align-items-end">

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Name (EN) {{ $i === 0 ? '<span class="text-danger">*</span>' : '' }}
                                    </label>
                                    <input type="text"
                                           name="skills[{{ $i }}][name_en]"
                                           class="form-control"
                                           value="{{ $skill['name_en'] ?? '' }}"
                                           placeholder="{{ $i === 0 ? 'Project Planning' : 'Optional' }}"
                                           {{ $i === 0 ? 'required' : '' }}>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Name (AR) {{ $i === 0 ? '<span class="text-danger">*</span>' : '' }}
                                    </label>
                                    <input type="text"
                                           name="skills[{{ $i }}][name_ar]"
                                           class="form-control"
                                           value="{{ $skill['name_ar'] ?? '' }}"
                                           placeholder="{{ $i === 0 ? 'تخطيط المشروع' : 'اختياري' }}"
                                           {{ $i === 0 ? 'required' : '' }}>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">
                                        Percentage {{ $i === 0 ? '<span class="text-danger">*</span>' : '' }}
                                    </label>
                                    <input type="number"
                                           name="skills[{{ $i }}][percentage]"
                                           class="form-control"
                                           min="0" max="100"
                                           value="{{ $skill['percentage'] ?? '' }}"
                                           placeholder="{{ $i === 0 ? '70' : 'Optional' }}"
                                           {{ $i === 0 ? 'required' : '' }}>
                                </div>

                                <div class="col-md-1 text-center">
                                    @if($i > 0)
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-skill">
                                            Trash
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-skill" class="btn btn-sm btn-outline-success">
                    Add Skill (max 3)
                </button>
            </div>

            <button type="submit" class="btn btn-primary">
                {{ $about->exists ? 'Update' : 'Create' }}
            </button>
            <a href="{{ route('admin.about_us.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>

<script>
    const maxSkills = 3;
    const container = document.getElementById('skills-container');
    const addBtn = document.getElementById('add-skill');

    container.addEventListener('click', e => {
        if (e.target.classList.contains('remove-skill')) {
            e.preventDefault();
            e.target.closest('.skill-item').remove();
            toggleAddButton();
        }
    });

    addBtn.addEventListener('click', () => {
        const current = container.querySelectorAll('.skill-item').length;
        if (current >= maxSkills) return;

        const index = current;
        const tmpl = `
            <div class="border p-3 rounded mb-3 skill-item bg-light">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Name (EN)</label>
                        <input type="text" name="skills[${index}][name_en]" class="form-control" placeholder="Optional">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Name (AR)</label>
                        <input type="text" name="skills[${index}][name_ar]" class="form-control" placeholder="اختياري">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Percentage</label>
                        <input type="number" name="skills[${index}][percentage]" class="form-control" min="0" max="100" placeholder="Optional">
                    </div>
                    <div class="col-md-1 text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-skill">Trash</button>
                    </div>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', tmpl);
        toggleAddButton();
    });

    function toggleAddButton() {
        const cnt = container.querySelectorAll('.skill-item').length;
        addBtn.disabled = cnt >= maxSkills;
        addBtn.textContent = cnt >= maxSkills ? 'Max 3 skills' : 'Add Skill (max 3)';
    }

    toggleAddButton();
</script>
@endsection