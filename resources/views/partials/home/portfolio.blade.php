<section class="eb-section eb-bg-white" id="portfolio">
    <div class="container">
        {{-- Section Header --}}
        <div class="row align-items-end mb-5 g-3">
            <div class="col-lg-8">
                <p class="eb-eyebrow mb-2">EVENT CONCEPTS &amp; INSPIRATION</p>
                <h2 class="eb-section-title mb-2">A little inspiration. A lot of possibility.</h2>
                <p class="eb-section-subtitle mb-0">
                    Illustrative event concepts showcasing the spaces, atmospheres, and styling directions we can craft for your occasion.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('events.index') }}" class="eb-text-link">
                    Explore event concepts <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        {{-- 3-Column Portfolio Grid --}}
        <div class="row g-4">
            @foreach ($portfolioItems as $item)
                <div class="col-md-6 col-lg-4">
                    <article class="eb-portfolio-card h-100">
                        <div class="eb-card-img-wrap eb-portfolio-img-wrap mb-3">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="eb-card-img" loading="lazy">
                            <span class="eb-portfolio-tag">{{ $item['category'] }}</span>
                            <a href="{{ route('events.show', $item['slug']) }}" class="eb-card-arrow-badge" aria-label="View {{ $item['title'] }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h3 class="eb-portfolio-title mb-1">{{ $item['title'] }}</h3>
                                <p class="eb-portfolio-meta mb-0">{{ $item['subtitle'] }}</p>
                            </div>
                            <a href="{{ route('events.show', $item['slug']) }}" class="eb-portfolio-inline-arrow" aria-label="Open {{ $item['title'] }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
