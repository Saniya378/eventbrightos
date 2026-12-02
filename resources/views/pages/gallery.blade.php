@extends('layouts.app')

@section('title', 'Gallery — Eventbrightos')
@section('meta_description', 'Explore the Eventbrightos event gallery featuring weddings, corporate stages, ballroom galas, and private dining tablescapes.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'STYLE & INSPIRATION GALLERY',
        'title' => 'Moments, spaces &amp; details.',
        'subtitle' => 'Illustrative table styling, stage design, and atmosphere inspiration across corporate, gala, wedding, and private dining formats.',
        'currentLabel' => 'Gallery',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            {{-- Filter Buttons --}}
            <div class="d-flex flex-wrap gap-2 mb-5" role="group" aria-label="Filter gallery by category">
                <button type="button" class="btn eb-filter-btn active" data-filter="all">All</button>
                <button type="button" class="btn eb-filter-btn" data-filter="weddings">Weddings</button>
                <button type="button" class="btn eb-filter-btn" data-filter="corporate">Corporate</button>
                <button type="button" class="btn eb-filter-btn" data-filter="galas">Galas</button>
                <button type="button" class="btn eb-filter-btn" data-filter="private">Private Dining</button>
            </div>

            {{-- Gallery Grid --}}
            <div class="row g-4" id="ebGalleryGrid">
                @foreach ($galleryItems as $item)
                    <div class="col-sm-6 col-lg-4 eb-gallery-col" data-category="{{ $item['category'] }}">
                        <figure class="eb-gallery-card mb-0">
                            <div class="eb-card-img-wrap eb-portfolio-img-wrap">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['label'] }}" class="eb-card-img" loading="lazy">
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
                            <figcaption class="pt-3">
                                <span class="eb-portfolio-title d-block fs-6">{{ $item['label'] }}</span>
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
