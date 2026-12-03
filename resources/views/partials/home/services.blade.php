<section class="eb-section eb-bg-white" id="services">
    <div class="container">
        {{-- Section Header --}}
        <div class="row align-items-end mb-5 g-3 eb-reveal">
            <div class="col-lg-8">
                <p class="eb-eyebrow mb-2">OUR SERVICES</p>
                <h2 class="eb-section-title mb-2">Every occasion. Expertly crafted.</h2>
                <p class="eb-section-subtitle mb-0">
                    From intimate celebrations to large-scale productions, we bring your vision together.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('services.index') }}" class="eb-text-link">
                    View all services <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        {{-- Interactive Occasion Filter Pills --}}
        @php
            $homeCategories = collect($services)->pluck('category')->filter()->unique()->values();
        @endphp
        <div class="d-flex flex-wrap gap-2 mb-4 eb-reveal" id="homeServiceFilters" role="tablist" aria-label="Explore celebrations by occasion">
            <button type="button" class="btn eb-filter-btn active" data-home-category="featured">
                Featured Highlights
            </button>
            @foreach ($homeCategories as $cat)
                <button type="button" class="btn eb-filter-btn" data-home-category="{{ $cat }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- Celebrations Grid --}}
        <div class="row g-4" id="homeServicesGrid">
            @foreach ($services as $service)
                <div class="col-md-6 col-lg-4 eb-home-service-col {{ $loop->index >= 3 ? 'd-none' : '' }}"
                     data-category="{{ $service['category'] ?? '' }}"
                     data-featured="{{ $loop->index < 3 ? 'true' : 'false' }}">
                    <article class="eb-card eb-service-card h-100 d-flex flex-column">
                        <div class="eb-card-img-wrap">
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="eb-card-img" loading="lazy">
                            @if (!empty($service['category']))
                                <span class="eb-portfolio-tag">{{ $service['category'] }}</span>
                            @endif
                            <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-arrow-badge" aria-label="Explore {{ $service['title'] }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                        <div class="eb-card-body d-flex flex-column flex-grow-1">
                            <h3 class="eb-card-title mb-2">{{ $service['title'] }}</h3>
                            <p class="eb-card-desc mb-4 flex-grow-1">{{ $service['description'] }}</p>
                            <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                                <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-link">
                                    Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                                <a href="{{ route('contact', ['event_type' => $service['title']]) }}" class="btn btn-sm eb-btn-gold">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <p class="eb-section-footnote mt-4 mb-0">
            Need something custom? Let&rsquo;s design a bespoke package for your occasion.
        </p>
    </div>
</section>
