@extends('layouts.app')

@section('title', 'About Us — Eventbrightos')
@section('meta_description', 'Learn about Eventbrightos, our event planning philosophy, four-step production process, and commitment to effortless hospitality.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'ABOUT EVENTBRIGHTOS',
        'title' => 'A passion for events. A commitment to you.',
        'subtitle' => 'We pair creative direction with disciplined logistics so every celebration feels effortless for you and unforgettable for your guests.',
        'currentLabel' => 'About Us',
    ])

    {{-- Philosophy Split Section --}}
    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 eb-reveal">
                    <div class="eb-about-media">
                        <img src="{{ asset('images/about-ballroom.jpg') }}" alt="Ballroom styled with round banquet tables and chandeliers" class="eb-about-img">
                    </div>
                </div>
                <div class="col-lg-6 eb-reveal eb-reveal-delay-1">
                    <p class="eb-eyebrow mb-2">OUR PHILOSOPHY</p>
                    <h2 class="eb-section-title mb-4">Thoughtful design meets calm execution.</h2>
                    <p class="eb-body-copy mb-3">
                        Every gathering begins with a clear purpose—whether bringing industry leaders together for a keynote summit or welcoming loved ones to an intimate candlelit table.
                    </p>
                    <p class="eb-body-copy mb-4">
                        Our planners work as an extension of your team or family, translating ideas into cohesive spatial styling, vetted vendor partnerships, and unhurried guest hospitality.
                    </p>
                    <p class="eb-about-highlight mb-4">
                        CRAFTED WITH INTENTION, PERSONALIZED TO YOUR STORY, AND EXECUTED WITHOUT STRESS.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('services.index') }}" class="btn eb-btn-gold">
                            Explore Services <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('events.index') }}" class="btn eb-btn-outline-dark">
                            View Our Events
                        </a>
                    </div>
                    @if (config('eventbrightos.email'))
                        <p class="small text-muted mt-3 mb-0">
                            <i class="bi bi-envelope eb-text-gold me-1"></i>
                            Direct inquiries: <a href="mailto:{{ config('eventbrightos.email') }}" class="text-decoration-none fw-semibold" style="color: var(--eb-navy);">{{ config('eventbrightos.email') }}</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Planning Process --}}
    <section class="eb-section eb-bg-cream">
        <div class="container">
            <div class="mb-5 eb-reveal">
                <p class="eb-eyebrow mb-2">HOW WE WORK</p>
                <h2 class="eb-section-title mb-2">From first conversation to final toast.</h2>
                <p class="eb-section-subtitle mb-0">
                    A structured, transparent planning rhythm designed to keep every decision clear and unhurried.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3 eb-reveal eb-reveal-delay-1">
                    <div class="eb-process-card h-100">
                        <span class="eb-step-number">01</span>
                        <h3 class="eb-feature-title mt-3 mb-2">Discovery &amp; Vision</h3>
                        <p class="eb-feature-desc mb-0">We listen to your goals, guest count, aesthetic preferences, and priorities to shape a clear direction.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 eb-reveal eb-reveal-delay-2">
                    <div class="eb-process-card h-100">
                        <span class="eb-step-number">02</span>
                        <h3 class="eb-feature-title mt-3 mb-2">Concept &amp; Curation</h3>
                        <p class="eb-feature-desc mb-0">We build tailored moodboards, floorplans, and a curated shortlist of venues and trusted creative partners.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 eb-reveal eb-reveal-delay-3">
                    <div class="eb-process-card h-100">
                        <span class="eb-step-number">03</span>
                        <h3 class="eb-feature-title mt-3 mb-2">Production &amp; Logistics</h3>
                        <p class="eb-feature-desc mb-0">Detailed run-of-show timelines, vendor confirmations, and technical rehearsals ensure nothing is left to chance.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 eb-reveal eb-reveal-delay-3">
                    <div class="eb-process-card h-100">
                        <span class="eb-step-number">04</span>
                        <h3 class="eb-feature-title mt-3 mb-2">On-Site Direction</h3>
                        <p class="eb-feature-desc mb-0">Our team oversees setup, guest flow, and every cue behind the scenes so you can be fully present.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Midnight Navy Experience Spotlight --}}
    @include('partials.home.experience')

    {{-- Reuse Features Section --}}
    @include('partials.home.features', ['features' => $features])

    @include('partials.home.cta-banner')
@endsection
