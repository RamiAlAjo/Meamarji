@extends('admin.layouts.app')

@section('title', 'Manage Services')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0">Services</h2>
        <a href="{{ route('admin.services.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Add Service
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <ul class="list-group list-group-flush sortable" id="services-list">
                @foreach($services as $service)
                    <li class="list-group-item d-flex align-items-center py-3" data-id="{{ $service->id }}">
                        <i class="bi bi-grip-vertical handle me-3 text-muted fs-5 cursor-grab"></i>

                        <div class="flex-fill">
                            @if($service->image)
                                <img src="{{ asset('/' . $service->image) }}"
                                     alt="{{ $service->title }}"
                                     class="rounded me-3"
                                     style="width:60px;height:60px;object-fit:cover;">
                            @else
                                <div class="bg-light border rounded me-3 d-inline-flex align-items-center justify-content-center"
                                     style="width:60px;height:60px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif

                            <strong>{{ $service->title_en }}</strong>
                            <small class="text-muted d-block">{{ $service->title_ar }}</small>
                        </div>

                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.services.destroy', $service) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this service?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                            <form action="{{ route('admin.services.toggle', $service) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <button type="submit"
                                        class="btn btn-sm {{ $service->is_active ? 'btn-success' : 'btn-outline-secondary' }}"
                                        title="{{ $service->is_active ? 'Active' : 'Inactive' }}">
                                    <i class="bi {{ $service->is_active ? 'bi-check-circle' : 'bi-circle' }}"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .cursor-grab { cursor: grab; }
    .cursor-grab:active { cursor: grabbing; }
    .sortable .list-group-item:hover { background:#f8f9fa; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    new Sortable(document.getElementById('services-list'), {
        handle: '.handle',
        animation: 150,
        onEnd: function () {
            const order = Array.from(document.querySelectorAll('#services-list li'))
                              .map(li => li.dataset.id);

            fetch('{{ route("admin.services.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order })
            });
        }
    });
</script>
@endpush