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

<div class="eb-celebration-marquee" aria-label="Signature Celebrations">
    <div class="eb-marquee-track">
        @php
            $marqueeItems = [
                ['label' => 'Mehndi Nights', 'cat' => 'Mehndi'],
                ['label' => 'Sunlit Mayoun', 'cat' => 'Mayoun'],
                ['label' => 'Sacred Nikkah', 'cat' => 'Nikkah'],
                ['label' => 'Royal Barat', 'cat' => 'Barat'],
                ['label' => 'Walima Receptions', 'cat' => 'Walima'],
                ['label' => 'Engagement Soirées', 'cat' => 'Engagement'],
                ['label' => 'Milestone Birthdays', 'cat' => 'Birthday'],
                ['label' => 'Event Photography & Film', 'cat' => 'Photography'],
                ['label' => 'Corporate Galas', 'cat' => 'Corporate & Stage'],
            ];
        @endphp
        @for ($repeat = 0; $repeat < 2; $repeat++)
            @foreach ($marqueeItems as $mItem)
                <a href="{{ route('services.index', ['category' => $mItem['cat']]) }}" class="eb-marquee-item">
                    <i class="bi bi-stars eb-text-gold" aria-hidden="true"></i>
                    <span>{{ $mItem['label'] }}</span>
                </a>
            @endforeach
        @endfor
    </div>
</div>
