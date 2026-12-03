@extends('layouts.app')

@section('title', $event['title'] . ' — Eventbrightos')
@section('meta_description', $event['summary'])

@section('content')
    @include('partials.page-header', [
        'eyebrow' => $event['category'],
        'title' => $event['title'],
        'subtitle' => $event['subtitle'],
        'parentLabel' => 'Our Events',
        'parentUrl' => route('events.index'),
        'currentLabel' => $event['title'],
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-7 eb-reveal">
                    <div class="eb-about-media mb-4">
                        <img src="{{ asset($event['image']) }}" alt="{{ $event['title'] }}" class="eb-about-img">
                    </div>

                    <p class="eb-eyebrow mb-2">CONCEPT DIRECTION</p>
                    <h2 class="eb-section-title mb-3">Design &amp; Atmosphere</h2>
                    <p class="eb-body-copy mb-4">{{ $event['summary'] }}</p>

                    <h3 class="eb-card-title mb-3">Concept Highlights</h3>
                    <ul class="list-unstyled eb-check-list mb-5">
                        @foreach ($event['highlights'] as $highlight)
                            <li>
                                <i class="bi bi-stars eb-text-gold"></i>
                                <span>{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <h3 class="eb-card-title mb-3">Event Snapshots</h3>
                    <div class="row g-3">
                        @foreach ($event['gallery'] as $idx => $img)
                            <div class="col-6 col-sm-4">
                                <button type="button"
                                        class="eb-thumb-wrap w-100 p-0 border-0 bg-transparent eb-lightbox-trigger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ebGalleryLightbox"
                                        data-img="{{ asset($img) }}"
                                        data-title="{{ $event['title'] }} — Photo {{ $idx + 1 }}"
                                        data-tag="{{ $event['category'] }}">
                                    <img src="{{ asset($img) }}" alt="{{ $event['title'] }} photo {{ $idx + 1 }}" class="eb-thumb-img" loading="lazy">
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="eb-sidebar-card">
                        <p class="eb-eyebrow mb-2">EVENT BRIEF</p>
                        <h3 class="eb-card-title mb-4">Production Profile</h3>

                        <div class="eb-meta-row">
                            <span class="eb-meta-label">Category</span>
                            <span class="eb-meta-value">{{ $event['category'] }}</span>
                        </div>
                        <div class="eb-meta-row">
                            <span class="eb-meta-label">Format</span>
                            <span class="eb-meta-value">{{ $event['format'] }}</span>
                        </div>
                        <div class="eb-meta-row border-0 pb-0">
                            <span class="eb-meta-label">Focus</span>
                            <span class="eb-meta-value">{{ $event['focus'] }}</span>
                        </div>

                        <hr class="eb-border-subtle my-4">

                        <p class="eb-body-copy mb-4">
                            Planning a similar gathering? Let&rsquo;s craft a bespoke concept around your venue and guest list.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('contact') }}" class="btn eb-btn-gold">
                                Plan a Similar Event <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('gallery') }}" class="btn eb-btn-outline-dark">
                                Browse Full Gallery
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related Events --}}
    <section class="eb-section eb-bg-cream">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                <div>
                    <p class="eb-eyebrow mb-1">MORE INSPIRATION</p>
                    <h2 class="eb-section-title mb-0">More Featured Events</h2>
                </div>
                <a href="{{ route('events.index') }}" class="eb-text-link">
                    All events <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach ($relatedEvents as $rel)
                    <div class="col-md-6">
                        <article class="eb-card h-100 d-flex flex-column">
                            <div class="eb-card-body d-flex flex-column flex-grow-1">
                                <p class="eb-eyebrow mb-2">{{ $rel['category'] }}</p>
                                <h3 class="eb-card-title mb-2">{{ $rel['title'] }}</h3>
                                <p class="eb-card-desc mb-3 flex-grow-1">{{ $rel['subtitle'] }}</p>
                                <a href="{{ route('events.show', $rel['slug']) }}" class="eb-card-link">
                                    View event details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.home.cta-banner')

    {{-- Lightbox Modal --}}
    <div class="modal fade" id="ebGalleryLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content eb-modal-content">
                <div class="modal-header border-0 pb-2">
                    <div>
                        <p class="eb-eyebrow mb-0" id="ebLightboxTag"></p>
                        <h5 class="modal-title eb-modal-title fs-5" id="ebLightboxTitle"></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <img src="" alt="" id="ebLightboxImg" class="w-100 rounded" style="max-height: 70vh; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
@endsection
