@extends('layouts.admin')

@section('title', 'Testimonials — Admin')
@section('page_title', 'Customer Reviews & Moderation')

@section('content')
    <div class="eb-stat-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
            <div>
                <h2 class="h6 fw-bold mb-1" style="color: var(--eb-navy);">Submitted Customer Reviews ({{ $testimonials->count() }})</h2>
                <p class="small text-muted mb-0">Customers submit reviews from the public Testimonials page. Approve genuine reviews to publish them on the website.</p>
            </div>
            <a href="{{ route('testimonials') }}" target="_blank" class="btn btn-sm eb-btn-outline-dark text-nowrap">
                View Public Page <i class="bi bi-box-arrow-up-right ms-1"></i>
            </a>
        </div>

        @if ($testimonials->isEmpty())
            <p class="text-muted small mb-0">No customer reviews submitted yet. Once a customer submits a review on `/testimonials`, it will appear here as Pending Approval.</p>
        @else
            <div class="row g-3">
                @foreach ($testimonials as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="text-warning small">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="badge {{ $item->is_published ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $item->is_published ? 'Published' : 'Pending Approval' }}
                                    </span>
                                </div>
                                <p class="small mb-2">&ldquo;{{ $item->quote }}&rdquo;</p>
                                <div class="fw-semibold small">{{ $item->author_name }}</div>
                                <div class="text-muted small mb-3">{{ $item->event_type }} &middot; {{ $item->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <form action="{{ route('admin.testimonials.toggle', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $item->is_published ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                        {{ $item->is_published ? 'Hide Review' : 'Approve & Publish' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this customer review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
