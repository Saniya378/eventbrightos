@extends('layouts.admin')

@section('title', 'Packages — Admin')
@section('page_title', 'Packages &amp; Pricing')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="small text-muted mb-0">Manage planning packages, inclusions, and pricing labels.</p>
        <a href="{{ route('admin.packages.create') }}" class="btn eb-btn-gold eb-btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Package
        </a>
    </div>

    <div class="row g-3">
        @forelse ($packages as $package)
            <div class="col-md-6 col-lg-4">
                <div class="eb-stat-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="eb-eyebrow">{{ $package->eyebrow }}</span>
                            <span class="badge {{ $package->is_published ? 'bg-success' : 'bg-secondary' }}">
                                {{ $package->is_published ? 'Published' : 'Hidden' }}
                            </span>
                        </div>
                        <h2 class="h6 fw-bold mb-1" style="color: var(--eb-navy);">{{ $package->name }}</h2>
                        <div class="fw-semibold small eb-text-gold mb-2">{{ $package->pricing_label }}</div>
                        <p class="small text-muted mb-3">{{ $package->summary }}</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" onsubmit="return confirm('Delete this package?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="eb-stat-card text-muted small">No packages found.</div></div>
        @endforelse
    </div>
@endsection
