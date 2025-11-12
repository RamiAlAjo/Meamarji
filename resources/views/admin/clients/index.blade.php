@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Clients Management</h2>
    <a href="{{ route('admin.client.create') }}" class="btn btn-primary mb-3">Add New Client</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Logo</th>
                    <th>Title (EN)</th>
                    <th>Title (AR)</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ $client->image_url }}" alt="{{ $client->title }}" width="80">
                    </td>
                    <td>{{ $client->client_title_en }}</td>
                    <td>{{ $client->client_title_ar }}</td>
                    <td>{{ $client->sort_order }}</td>
                    <td>
                        <a href="{{ route('admin.client.edit', $client) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.client.destroy', $client) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No clients found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection