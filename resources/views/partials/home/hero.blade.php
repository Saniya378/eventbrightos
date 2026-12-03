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
    </div>
</section>
