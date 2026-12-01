<section class="eb-section eb-bg-white" id="services">
    <div class="container">
        {{-- Section Header --}}
        <div class="row align-items-end mb-5 g-3">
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

        {{-- 3-Column Services Grid --}}
        <div class="row g-4">
            @foreach ($services as $service)
                <div class="col-md-6 col-lg-4">
                    <article class="eb-card eb-service-card h-100 d-flex flex-column">
                        <div class="eb-card-img-wrap">
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="eb-card-img" loading="lazy">
                            <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-arrow-badge" aria-label="Explore {{ $service['title'] }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                        <div class="eb-card-body d-flex flex-column flex-grow-1">
                            <h3 class="eb-card-title mb-2">{{ $service['title'] }}</h3>
                            <p class="eb-card-desc mb-4 flex-grow-1">{{ $service['description'] }}</p>
                            <a href="{{ route('services.show', $service['slug']) }}" class="eb-card-link">
                                Learn more <i class="bi bi-arrow-right ms-1"></i>
                            </a>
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
