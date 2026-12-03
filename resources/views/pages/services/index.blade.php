@extends('layouts.app')

@section('title', 'Services — Eventbrightos')
@section('meta_description', 'Explore Eventbrightos event services including Mehndi, Mayoun, Nikkah, Barat, Walima, Engagement, Birthday, Anniversary, and Corporate events.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'OUR SERVICES',
        'title' => 'Every occasion. Expertly crafted.',
        'subtitle' => 'Filter or search by event type—Mehndi, Mayoun, Nikkah, Barat, Walima, Engagement, Birthday, Anniversary, or Corporate—and book your consultation.',
        'currentLabel' => 'Services',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            {{-- Search & Category Dropdown Filter Bar --}}
            <form action="{{ route('services.index') }}" method="GET" class="eb-sidebar-card p-3 p-md-4 mb-5 eb-reveal">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="ebServiceSearch" class="form-label eb-form-label">Search Event Service</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text"
                                   class="form-control eb-form-control border-start-0"
                                   id="ebServiceSearch"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Search e.g. Mehndi, Nikkah, Birthday...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="ebServiceCategory" class="form-label eb-form-label">Filter by Category</label>
                        <select class="form-select eb-form-control" id="ebServiceCategory" name="category">
                            <option value="">All Event Services</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ strcasecmp($selectedCategory, $cat) === 0 ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn eb-btn-gold flex-grow-1">Filter</button>
                        <a href="{{ route('services.index') }}" class="btn eb-btn-outline-dark" id="ebServiceReset">Reset</a>
                    </div>
                </div>
            </form>

            {{-- Services Grid --}}
            <div class="row g-4" id="ebServicesGrid">
                @forelse ($services as $service)
                    <div class="col-md-6 col-lg-4 eb-service-col"
                         data-category="{{ strtolower($service['category']) }}"
                         data-search="{{ strtolower($service['title'] . ' ' . $service['category'] . ' ' . $service['description']) }}">
                        <article class="eb-card eb-service-card h-100 d-flex flex-column">
                            <div class="eb-card-img-wrap">
                                <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="eb-card-img" loading="lazy">
                                <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-arrow-badge" aria-label="View {{ $service['title'] }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="eb-card-body d-flex flex-column flex-grow-1">
                                <p class="eb-eyebrow mb-2">{{ $service['category'] }}</p>
                                <h2 class="eb-card-title mb-2">{{ $service['title'] }}</h2>
                                <p class="eb-card-desc mb-4 flex-grow-1">{{ $service['description'] }}</p>
                                <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top eb-border-subtle">
                                    <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-link">
                                        Details <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                    <a href="{{ route('contact', ['event_type' => $service['title']]) }}" class="btn eb-btn-gold eb-btn-sm">
                                        Book Consultation
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="eb-note-banner text-center py-4">
                            <p class="mb-2 fw-semibold">No matching event services found.</p>
                            <a href="{{ route('services.index') }}" class="eb-text-link">Show all services</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div id="ebServicesEmpty" class="eb-note-banner text-center py-4 mt-4 d-none">
                <p class="mb-2 fw-semibold">No matching event services found.</p>
                <button type="button" class="btn btn-sm eb-btn-outline-dark" id="ebServicesClearBtn">Show all services</button>
            </div>
        </div>
    </section>

    @include('partials.home.features', ['features' => $features])
    @include('partials.home.cta-banner')
@endsection
