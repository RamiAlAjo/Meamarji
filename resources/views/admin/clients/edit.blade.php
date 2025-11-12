{{-- create.blade.php & edit.blade.php --}}
@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>{{ isset($client) ? 'Edit' : 'Add' }} Client</h2>

    <form action="{{ isset($client) ? route('admin.client.update', $client) : route('admin.client.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($client)) @method('PUT') @endif

        <div class="mb-3">
            <label>Title (English)</label>
            <input type="text" name="client_title_en" class="form-control"
                   value="{{ old('client_title_en', $client->client_title_en ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Title (Arabic)</label>
            <input type="text" name="client_title_ar" class="form-control"
                   value="{{ old('client_title_ar', $client->client_title_ar ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Logo Image</label>
            <input type="file" name="client_image" class="form-control"
                   accept="image/*" {{ !isset($client) ? 'required' : '' }}>
            @if(isset($client) && $client->client_image)
                <img src="{{ $client->image_url }}" alt="Current" width="150" class="mt-2">
            @endif
        </div>

        <div class="mb-3">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                   value="{{ old('sort_order', $client->sort_order ?? 0) }}" min="0">
        </div>

        <button type="submit" class="btn btn-success">
            {{ isset($client) ? 'Update' : 'Save' }}
        </button>
        <a href="{{ route('admin.client.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection