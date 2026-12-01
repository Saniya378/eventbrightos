@extends('layouts.app')

@section('title', 'Services — Eventbrightos')
@section('meta_description', 'Explore Eventbrightos services including corporate conferences, weddings, black-tie galas, and intimate private soirées.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'OUR SERVICES',
        'title' => 'Every occasion. Expertly crafted.',
        'subtitle' => 'From executive conferences to black-tie galas and intimate soirées, explore how we bring your vision together.',
        'currentLabel' => 'Services',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-md-6 col-lg-4">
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
                                <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-link">
                                    View service details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.home.features', ['features' => $features])
    @include('partials.home.cta-banner')
@endsection
