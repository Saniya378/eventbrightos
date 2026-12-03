@php
    $transTitle = \App\Models\SiteSetting::getValue('transformation_title', 'See how we transform an empty space.');
    $transSubtitle = \App\Models\SiteSetting::getValue('transformation_subtitle', 'Drag the slider left or right to compare a bare venue before setup with our signature lit floral & stage transformation.');
    $beforeImg = \App\Models\SiteSetting::getValue('transformation_before_image', 'images/themes/venue-before.jpg');
    $afterImg = \App\Models\SiteSetting::getValue('transformation_after_image', 'images/themes/venue-after.jpg');
@endphp
<section class="eb-section eb-bg-white eb-reveal" id="transformation">
    <div class="container">
        <div class="row align-items-end justify-content-between mb-4 g-3">
            <div class="col-lg-8">
                <p class="eb-eyebrow mb-2">THE EVENTBRIGHTOS TRANSFORMATION</p>
                <h2 class="eb-section-title mb-2">{{ $transTitle }}</h2>
                <p class="eb-section-subtitle mb-0">
                    {{ $transSubtitle }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact') }}" class="eb-text-link">
                    Transform your venue <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="eb-compare-container" id="ebCompareWrap">
            <img src="{{ asset($afterImg) }}"
                 alt="Venue transformed with champagne gold stage, fairy lights, and floral tables"
                 class="eb-compare-img">
            <div class="eb-compare-before-wrap" id="ebCompareBefore">
                <img src="{{ asset($beforeImg) }}"
                     alt="Empty undecorated banquet hall before Eventbrightos setup"
                     class="eb-compare-img">
            </div>

            <span class="eb-compare-badge eb-compare-badge-before">BEFORE SETUP</span>
            <span class="eb-compare-badge eb-compare-badge-after">AFTER EVENTBRIGHTOS</span>

            <div class="eb-compare-divider" id="ebCompareDivider">
                <span class="eb-compare-handle" aria-hidden="true">
                    <i class="bi bi-arrows-expand-vertical" style="transform: rotate(90deg);"></i>
                </span>
            </div>

            <input type="range"
                   class="eb-compare-range"
                   id="ebCompareRange"
                   min="5"
                   max="95"
                   value="50"
                   aria-label="Compare venue before and after Eventbrightos setup">
        </div>
    </div>
</section>
