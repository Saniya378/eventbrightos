@php
    $heroImage = \App\Models\SiteSetting::getValue('hero_image', 'images/hero-event.jpg');
    $heroEyebrow = \App\Models\SiteSetting::getValue('hero_eyebrow', 'BESPOKE EVENT PLANNING & DESIGN');
    $heroSubtitle = \App\Models\SiteSetting::getValue('hero_subtitle', 'We craft tailored weddings, corporate gatherings, and milestone celebrations with precision, warmth, and timeless aesthetic detail.');
    $heroTrust = \App\Models\SiteSetting::getValue('hero_trust', 'Bespoke planning, spatial design & seamless on-site direction');
@endphp
<section class="eb-hero" id="home">
    <div class="eb-hero-bg" style="background-image: url('{{ asset($heroImage) }}');"></div>
    <div class="eb-hero-overlay"></div>

    <div class="container position-relative eb-hero-content">
        <div class="row">
            <div class="col-lg-7 col-xl-6">
                <div class="eb-hero-live-pill mb-3">
                    <span class="eb-live-dot" aria-hidden="true"></span>
                    <span>Now Booking 2026 Weddings, Galas &amp; Celebrations</span>
                </div>

                <p class="eb-hero-eyebrow mb-3">
                    <span class="eb-eyebrow-line"></span>
                    {{ $heroEyebrow }}
                </p>

                <h1 class="eb-hero-title mb-4">
                    Turning Your Ideas<br>
                    Into <em class="eb-hero-accent eb-gold-shimmer">Memorable</em><br>
                    Experiences
                </h1>

                <p class="eb-hero-subtitle mb-4">
                    {{ $heroSubtitle }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <a href="#contact" class="btn eb-btn-gold">
                        Plan Your Event <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="#portfolio" class="btn eb-btn-outline-light">
                        Explore Our Work <i class="bi bi-arrow-down ms-2"></i>
                    </a>
                </div>

                <p class="eb-hero-trust mb-0">
                    <i class="bi bi-stars eb-text-gold me-2"></i>
                    {{ $heroTrust }}
                </p>
            </div>
        </div>

        <div class="eb-quick-quote-wrap mt-4 mt-lg-5">
            <form action="{{ route('contact') }}" method="GET" class="eb-quick-quote-bar">
                <div class="row g-2 g-md-3 align-items-end">
                    <div class="col-md-4 col-lg-3">
                        <label for="heroEventType" class="eb-quick-quote-label">Celebration Type</label>
                        <select id="heroEventType" name="event_type" class="form-select eb-quick-quote-input">
                            <option value="">Select Event Type</option>
                            @foreach (\App\Support\EventData::services() as $srv)
                                <option value="{{ $srv['title'] }}">{{ $srv['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="heroGuests" class="eb-quick-quote-label">Expected Guests</label>
                        <input type="number" id="heroGuests" name="expected_guests" min="1" max="50000" class="form-control eb-quick-quote-input" placeholder="e.g. 200">
                    </div>
                    <div class="col-6 col-md-5 col-lg-4">
                        <label for="heroLocation" class="eb-quick-quote-label">Venue / City</label>
                        <input type="text" id="heroLocation" name="event_location" class="form-control eb-quick-quote-input" placeholder="e.g. Gilgit, Serena Hotel">
                    </div>
                    <div class="col-12 col-lg-3">
                        <button type="submit" class="btn eb-btn-gold w-100 eb-quick-quote-btn">
                            Get Free Quote <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
