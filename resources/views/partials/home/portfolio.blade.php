<section class="eb-section eb-bg-white" id="portfolio">
    <div class="container">
        {{-- Section Header --}}
        <div class="row align-items-end mb-5 g-3 eb-reveal">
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

        {{-- Asymmetric Bento Editorial Grid --}}
        @php
            $leadItem = $portfolioItems[0] ?? null;
            $sideItems = array_slice($portfolioItems, 1);
        @endphp
        <div class="row g-4 align-items-stretch">
            @if ($leadItem)
                <div class="col-lg-7 eb-reveal">
                    <article class="eb-portfolio-card eb-bento-lead h-100 d-flex flex-column">
                        <div class="eb-card-img-wrap eb-bento-lead-img mb-3 flex-grow-1">
                            <img src="{{ asset($leadItem['image']) }}" alt="{{ $leadItem['title'] }}" class="eb-card-img" loading="lazy">
                            <span class="eb-portfolio-tag">{{ $leadItem['category'] }}</span>
                            <a href="{{ route('events.show', $leadItem['slug']) }}" class="eb-card-arrow-badge" aria-label="View {{ $leadItem['title'] }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h3 class="eb-portfolio-title fs-4 mb-1">{{ $leadItem['title'] }}</h3>
                                <p class="eb-portfolio-meta mb-0">{{ $leadItem['subtitle'] }}</p>
                            </div>
                            <a href="{{ route('events.show', $leadItem['slug']) }}" class="eb-portfolio-inline-arrow" aria-label="Open {{ $leadItem['title'] }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endif

            @if (!empty($sideItems))
                <div class="col-lg-5 d-flex flex-column gap-4">
                    @foreach ($sideItems as $item)
                        <article class="eb-portfolio-card eb-bento-side flex-grow-1 d-flex flex-column eb-reveal eb-reveal-delay-{{ min($loop->iteration, 3) }}">
                            <div class="eb-card-img-wrap eb-bento-side-img mb-3">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="eb-card-img" loading="lazy">
                                <span class="eb-portfolio-tag">{{ $item['category'] }}</span>
                                <a href="{{ route('events.show', $item['slug']) }}" class="eb-card-arrow-badge" aria-label="View {{ $item['title'] }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="d-flex justify-content-between align-items-start gap-2 mt-auto">
                                <div>
                                    <h3 class="eb-portfolio-title mb-1">{{ $item['title'] }}</h3>
                                    <p class="eb-portfolio-meta mb-0">{{ $item['subtitle'] }}</p>
                                </div>
                                <a href="{{ route('events.show', $item['slug']) }}" class="eb-portfolio-inline-arrow" aria-label="Open {{ $item['title'] }}">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
