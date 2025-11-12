{{-- resources/views/admin/projects/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Create Project')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">Create Project</h1>
        <a href="{{ route('admin.project.index') }}" class="btn btn-secondary">Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.project.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Titles -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Title (EN) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror"
                               value="{{ old('title_en') }}" required>
                        @error('title_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Title (AR) <span class="text-danger">*</span></label>
                        <input type="text" name="title_ar" class="form-control @error('title_ar') is-invalid @enderror"
                               value="{{ old('title_ar') }}" dir="rtl" required>
                        @error('title_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Multiple Images -->
                <div class="mb-3">
                    <label>Images <span class="text-danger">*</span> (Hold Ctrl/Cmd to select multiple)</label>
                    <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror"
                           accept="image/*" multiple required>
                    @error('images') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">You can select multiple images at once.</small>
                </div>

                <!-- Short Description -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Short Description (EN)</label>
                        <textarea name="short_description_en" class="form-control" rows="2">{{ old('short_description_en') }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Short Description (AR)</label>
                        <textarea name="short_description_ar" class="form-control" rows="2" dir="rtl">{{ old('short_description_ar') }}</textarea>
                    </div>
                </div>

                <!-- Categories -->
                <div class="mb-3">
                    <label>Categories <span class="text-danger">*</span></label>
                    <div>
                        @foreach($categories as $cat)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                   id="cat{{ $cat->id }}" {{ in_array($cat->id, old('categories', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="cat{{ $cat->id }}">{{ $cat->name }}</label>
                        </div>
                        @endforeach
                    </div>
                    @error('categories') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-success">Save Project</button>
                <a href="{{ route('admin.project.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection