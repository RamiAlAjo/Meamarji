@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">Create Category</h1>
        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">
            Back to List
        </a>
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
            <form action="{{ route('admin.category.store') }}" method="POST">
                @csrf

                <!-- English Name -->
                <div class="mb-3">
                    <label for="name_en" class="form-label">Name (English) <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name_en"
                           name="name_en"
                           class="form-control @error('name_en') is-invalid @enderror"
                           value="{{ old('name_en') }}"
                           required>
                    @error('name_en')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Arabic Name -->
                <div class="mb-3">
                    <label for="name_ar" class="form-label">Name (Arabic) <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name_ar"
                           name="name_ar"
                           class="form-control @error('name_ar') is-invalid @enderror"
                           value="{{ old('name_ar') }}"
                           dir="rtl"
                           required>
                    @error('name_ar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- English Description -->
                <div class="mb-3">
                    <label for="description_en" class="form-label">Description (English)</label>
                    <textarea id="description_en"
                              name="description_en"
                              class="form-control"
                              rows="4">{{ old('description_en') }}</textarea>
                </div>

                <!-- Arabic Description -->
                <div class="mb-3">
                    <label for="description_ar" class="form-label">Description (Arabic)</label>
                    <textarea id="description_ar"
                              name="description_ar"
                              class="form-control"
                              rows="4"
                              dir="rtl">{{ old('description_ar') }}</textarea>
                </div>

                <!-- Active Status -->
                <div class="mb-3 form-check">
                    <input type="checkbox"
                           name="is_active"
                           id="is_active"
                           class="form-check-input"
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Save Category
                    </button>
                    <a href="{{ route('admin.category.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection