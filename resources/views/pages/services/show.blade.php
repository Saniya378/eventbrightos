@extends('layouts.app')

@section('title', $service['title'] . ' — Eventbrightos')
@section('meta_description', $service['description'])

@section('content')
    @include('partials.page-header', [
        'eyebrow' => $service['category'],
        'title' => $service['title'],
        'subtitle' => $service['lead'],
        'parentLabel' => 'Services',
        'parentUrl' => route('services.index'),
        'currentLabel' => $service['title'],
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-7 eb-reveal">
                    <div class="eb-about-media mb-4">
                        <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="eb-about-img">
                    </div>

                    <p class="eb-eyebrow mb-2">OVERVIEW</p>
                    <h2 class="eb-section-title mb-3">Tailored planning &amp; production</h2>
                    <p class="eb-body-copy mb-4">{{ $service['overview'] }}</p>

                    <h3 class="eb-card-title mb-3">What&rsquo;s Included</h3>
                    <ul class="list-unstyled eb-check-list mb-5">
                        @foreach ($service['deliverables'] as $deliverable)
                            <li>
                                <i class="bi bi-check2-circle eb-text-gold"></i>
                                <span>{{ $deliverable }}</span>
                            </li>
                        @endforeach
                    </ul>

                    @php
                        $serviceGallery = $service['gallery'] ?? [$service['image']];
                    @endphp
                    <h3 class="eb-card-title mb-3">Service Gallery &amp; Setup Snapshots</h3>
                    <div class="row g-3">
                        @foreach ($serviceGallery as $idx => $img)
                            <div class="col-6 col-sm-4">
                                <button type="button"
                                        class="eb-thumb-wrap w-100 p-0 border-0 bg-transparent eb-lightbox-trigger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ebGalleryLightbox"
                                        data-img="{{ asset($img) }}"
                                        data-title="{{ $service['title'] }} — Photo {{ $idx + 1 }}"
                                        data-tag="{{ $service['category'] }}">
                                    <img src="{{ asset($img) }}" alt="{{ $service['title'] }} photo {{ $idx + 1 }}" class="eb-thumb-img" loading="lazy">
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="eb-sidebar-card">
                        <p class="eb-eyebrow mb-2">IDEAL FOR</p>
                        <h3 class="eb-card-title mb-3">Occasions We Support</h3>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($service['ideal_for'] as $tag)
                                <span class="eb-pill-tag">{{ $tag }}</span>
                            @endforeach
                        </div>

                        <hr class="eb-border-subtle my-4">

                        <p class="eb-body-copy mb-4">
                            Ready to discuss your date, venue, and guest experience? Request a tailored proposal with our planning team.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('contact', ['event_type' => $service['title']]) }}" class="btn eb-btn-gold">
                                Book a Consultation <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('packages') }}" class="btn eb-btn-outline-dark">
                                Compare Packages
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Other Services --}}
    <section class="eb-section eb-bg-cream">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                <div>
                    <p class="eb-eyebrow mb-1">EXPLORE MORE</p>
                    <h2 class="eb-section-title mb-0">Other Services</h2>
                </div>
                <a href="{{ route('services.index') }}" class="eb-text-link">
                    All services <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach ($otherServices as $other)
                    <div class="col-md-6">
                        <article class="eb-card h-100 d-flex flex-column">
                            <div class="eb-card-body d-flex flex-column flex-grow-1">
                                <p class="eb-eyebrow mb-2">{{ $other['category'] }}</p>
                                <h3 class="eb-card-title mb-2">{{ $other['title'] }}</h3>
                                <p class="eb-card-desc mb-3 flex-grow-1">{{ $other['description'] }}</p>
                                <a href="{{ route('services.show', $other['slug']) }}" class="eb-card-link">
                                    Learn more <i class="bi bi-arrow-right ms-1"></i>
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
