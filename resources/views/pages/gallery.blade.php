@extends('layouts.app')

@section('title', 'Gallery — Eventbrightos')
@section('meta_description', 'Explore authentic Eventbrightos media from our official YouTube Shorts and Facebook page across weddings, stage decoration, and event highlights.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'OFFICIAL MEDIA GALLERY',
        'title' => 'Moments, spaces &amp; details.',
        'subtitle' => 'Authentic highlights sourced from Eventbrightos official social channels across weddings, stage decoration, and event highlights.',
        'currentLabel' => 'Gallery',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            {{-- Filter Buttons & Source Transparency Note --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter gallery by category">
                    <button type="button" class="btn eb-filter-btn active" data-filter="all">All</button>
                    <button type="button" class="btn eb-filter-btn" data-filter="weddings">Weddings</button>
                    <button type="button" class="btn eb-filter-btn" data-filter="decoration">Stage &amp; Decoration</button>
                    <button type="button" class="btn eb-filter-btn" data-filter="highlights">Event Highlights</button>
                </div>
                <p class="eb-section-footnote mb-0">
                    Sourced from official Eventbrightos YouTube &amp; Facebook channels.
                </p>
            </div>

            {{-- Gallery Grid --}}
            <div class="row g-4 justify-content-center" id="ebGalleryGrid">
                @foreach ($galleryItems as $item)
                    <div class="col-sm-6 col-lg-3 eb-gallery-col eb-reveal eb-reveal-delay-{{ min($loop->iteration, 3) }}" data-category="{{ $item['category'] }}">
                        <figure class="eb-gallery-card mb-0">
                            <div class="eb-card-img-wrap eb-gallery-img-wrap">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['label'] }} — Eventbrightos" class="eb-card-img eb-gallery-img" loading="lazy">
                                <span class="eb-portfolio-tag">{{ $item['tag'] }}</span>
                                <button type="button"
                                        class="eb-card-arrow-badge border-0 eb-lightbox-trigger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ebGalleryLightbox"
                                        data-img="{{ asset($item['image']) }}"
                                        data-title="{{ $item['label'] }}"
                                        data-tag="{{ $item['tag'] }}"
                                        aria-label="Enlarge {{ $item['label'] }}">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </button>
                            </div>
                            <figcaption class="pt-3 d-flex justify-content-between align-items-start gap-2">
                                <span class="eb-portfolio-title d-block fs-6">{{ $item['label'] }}</span>
                                @if (!empty($item['source_url']))
                                    <a href="{{ $item['source_url'] }}" target="_blank" rel="noopener noreferrer" class="eb-card-link small text-nowrap">
                                        Source <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                @endif
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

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

    @include('partials.home.cta-banner')
@endsection
