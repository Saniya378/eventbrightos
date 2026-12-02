@extends('layouts.admin')

@section('title', 'Services — Admin')
@section('page_title', 'Services Catalogue')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="small text-muted mb-0">Manage services displayed on the Homepage, Services page, and Service Details.</p>
        <a href="{{ route('admin.services.create') }}" class="btn eb-btn-gold eb-btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Service
        </a>
    </div>

    <div class="eb-stat-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td><img src="{{ asset($service->image) }}" alt="{{ $service->title }}" class="rounded" style="width: 68px; height: 48px; object-fit: cover;"></td>
                            <td>
                                <div class="fw-semibold">{{ $service->title }}</div>
                                <div class="text-muted">{{ \Illuminate\Support\Str::limit($service->description, 75) }}</div>
                            </td>
                            <td>{{ $service->category }}</td>
                            <td>
                                <span class="badge {{ $service->is_published ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $service->is_published ? 'Published' : 'Hidden' }}
                                </span>
                            </td>
                            <td>{{ $service->sort_order }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No services found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
