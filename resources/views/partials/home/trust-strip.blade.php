<section class="eb-trust-strip" aria-label="Our Core Commitments">
    <div class="container">
        <div class="row g-3 justify-content-between align-items-center text-center text-md-start">
            @foreach ($trustItems as $item)
                <div class="col-6 col-md-auto">
                    <div class="eb-trust-item d-inline-flex align-items-center gap-2">
                        <i class="bi {{ $item['icon'] }} eb-text-gold"></i>
                        <span>{{ $item['label'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
