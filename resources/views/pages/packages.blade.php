@extends('layouts.app')

@section('title', 'Packages — Eventbrightos')
@section('meta_description', 'Compare Eventbrightos event planning packages from day-of coordination to full-service planning and bespoke corporate production.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'PLANNING PACKAGES',
        'title' => 'Thoughtful support, tailored to your scope.',
        'subtitle' => 'Every celebration is unique. We structure our partnerships around the level of creative direction and coordination your event requires.',
        'currentLabel' => 'Packages',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                @foreach ($packages as $package)
                    <div class="col-lg-4 eb-reveal eb-reveal-delay-{{ min($loop->iteration, 3) }}">
                        <div class="eb-package-card {{ $package['featured'] ? 'is-featured' : '' }} h-100 d-flex flex-column">
                            <div class="mb-4">
                                <p class="eb-eyebrow mb-2">{{ $package['eyebrow'] }}</p>
                                <h2 class="eb-card-title fs-4 mb-2">{{ $package['name'] }}</h2>
                                <p class="eb-package-price mb-3">{{ $package['pricing_label'] }}</p>
                                <p class="eb-card-desc mb-0">{{ $package['summary'] }}</p>
                            </div>

                            <hr class="eb-border-subtle my-0 mb-4">

                            <ul class="list-unstyled eb-check-list mb-4 flex-grow-1">
                                @foreach ($package['inclusions'] as $item)
                                    <li>
                                        <i class="bi bi-check2-circle eb-text-gold"></i>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{ route('contact') }}" class="btn {{ $package['featured'] ? 'eb-btn-gold' : 'eb-btn-outline-dark' }} w-100">
                                Request a Custom Proposal <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="eb-note-banner mt-5">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <h3 class="eb-card-title mb-1">Need a custom hybrid scope?</h3>
                        <p class="eb-card-desc mb-0">
                            Share your event date, guest count, and priorities during a consultation—we&rsquo;ll prepare a clear, itemized proposal tailored to your occasion.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('contact') }}" class="eb-text-link">
                            Schedule a consultation <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.home.budget-estimator')

    @include('partials.home.cta-banner')
@endsection
