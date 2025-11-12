@extends('admin.layouts.app')
@section('content')
<h1>Upload Portfolio (PDF / DOC)</h1>

<form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Title (EN)</label>
        <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en') }}">
        @error('title_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Title (AR)</label>
        <input type="text" name="title_ar" class="form-control @error('title_ar') is-invalid @enderror" value="{{ old('title_ar') }}">
        @error('title_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Description (EN)</label>
        <textarea name="description_en" rows="4" class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en') }}</textarea>
        @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Description (AR)</label>
        <textarea name="description_ar" rows="4" class="form-control @error('description_ar') is-invalid @enderror">{{ old('description_ar') }}</textarea>
        @error('description_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Resume (PDF / DOC / DOCX) <span class="text-danger">*</span></label>
        <input type="file" name="resume" class="form-control @error('resume') is-invalid @enderror" accept=".pdf,.doc,.docx">
        @error('resume') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-success">Upload</button>
    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection