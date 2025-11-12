@extends('admin.layouts.app')
@section('content')
<h1>Edit Portfolio</h1>

<form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    {{-- same fields as create, pre-filled --}}
    <div class="mb-3">
        <label>Title (EN)</label>
        <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $portfolio->title_en) }}">
    </div>

    <div class="mb-3">
        <label>Title (AR)</label>
        <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $portfolio->title_ar) }}">
    </div>

    <div class="mb-3">
        <label>Description (EN)</label>
        <textarea name="description_en" rows="4" class="form-control">{{ old('description_en', $portfolio->description_en) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Description (AR)</label>
        <textarea name="description_ar" rows="4" class="form-control">{{ old('description_ar', $portfolio->description_ar) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Replace Resume (optional)</label>
        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
        @if($portfolio->resume)
            <small>Current: <a href="{{ $portfolio->resume_url }}" target="_blank">download</a></small>
        @endif
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection