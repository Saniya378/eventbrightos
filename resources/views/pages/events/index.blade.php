@extends('layouts.app')

@section('title', 'Our Events — Eventbrightos')
@section('meta_description', 'Browse the Eventbrightos portfolio of corporate summits, candlelit estate dinners, and live cultural gala productions.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'FEATURED PORTFOLIO',
        'title' => 'A little inspiration. A lot of possibility.',
        'subtitle' => 'A curated look at the spaces, gatherings, and live experiences we have designed and produced.',
        'currentLabel' => 'Our Events',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-4">
                @foreach ($portfolioItems as $item)
                    <div class="col-md-6 col-lg-4">
                        <article class="eb-portfolio-card h-100">
                            <div class="eb-card-img-wrap eb-portfolio-img-wrap mb-3">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="eb-card-img" loading="lazy">
                                <span class="eb-portfolio-tag">{{ $item['category'] }}</span>
                                <a href="{{ route('events.show', $item['slug']) }}" class="eb-card-arrow-badge" aria-label="View {{ $item['title'] }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h2 class="eb-portfolio-title mb-1">
                                        <a href="{{ route('events.show', $item['slug']) }}" class="text-decoration-none text-reset">
                                            {{ $item['title'] }}
                                        </a>
                                    </h2>
                                    <p class="eb-portfolio-meta mb-2">{{ $item['subtitle'] }}</p>
                                    <a href="{{ route('events.show', $item['slug']) }}" class="eb-card-link">
                                        Explore event <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                                <a href="{{ route('events.show', $item['slug']) }}" class="eb-portfolio-inline-arrow" aria-label="Open {{ $item['title'] }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.home.cta-banner')
@endsection
