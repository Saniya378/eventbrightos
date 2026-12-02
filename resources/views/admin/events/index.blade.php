@extends('layouts.admin')

@section('title', 'Events — Admin')
@section('page_title', 'Events & Concepts')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="small text-muted mb-0">Manage events displayed on the Homepage and Our Events pages.</p>
        <a href="{{ route('admin.events.create') }}" class="btn eb-btn-gold eb-btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Event
        </a>
    </div>

    <div class="eb-stat-card">
        @if ($events->isEmpty())
            <p class="text-muted small mb-0">No events added yet.</p>
        @else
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
                        @foreach ($events as $event)
                            <tr>
                                <td>
                                    <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="rounded" style="width: 68px; height: 48px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $event->title }}</div>
                                    <div class="text-muted">{{ $event->subtitle }}</div>
                                </td>
                                <td>{{ $event->category }}</td>
                                <td>
                                    <span class="badge {{ $event->is_published ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $event->is_published ? 'Published' : 'Hidden' }}
                                    </span>
                                </td>
                                <td>{{ $event->sort_order }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete this event?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
