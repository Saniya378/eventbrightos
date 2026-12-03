<section class="eb-section eb-bg-cream" id="features">
    <div class="container">
        <div class="mb-5 eb-reveal">
            <p class="eb-eyebrow mb-2">THE EVENTBRIGHTOS DIFFERENCE</p>
            <h2 class="eb-section-title mb-0">More than an event. A thoughtful experience.</h2>
        </div>

        <div class="row g-4">
            @foreach ($features as $feature)
                <div class="col-sm-6 col-lg-3 eb-reveal eb-reveal-delay-{{ min($loop->iteration, 3) }}">
                    <div class="eb-feature-item h-100">
                        <div class="eb-feature-icon mb-3">
                            <i class="bi {{ $feature['icon'] }}"></i>
                        </div>
                        <h3 class="eb-feature-title mb-2">{{ $feature['title'] }}</h3>
                        <p class="eb-feature-desc mb-0">{{ $feature['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
