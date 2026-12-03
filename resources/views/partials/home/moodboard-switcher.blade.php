<section class="eb-section eb-bg-cream eb-reveal" id="moodboard">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <p class="eb-eyebrow mb-2">CURATED COLOR &amp; MOOD PALETTES</p>
                <h2 class="eb-section-title mb-3">Choose your celebration vibe.</h2>
                <p class="eb-body-copy mb-4">
                    Tap any signature palette below to preview the atmosphere, florals, and color harmony we craft for each occasion.
                </p>

                @php
                    $moodThemes = [
                        [
                            'id' => 'mehndi',
                            'label' => 'Marigold & Emerald',
                            'occasion' => 'Mehndi Ceremony',
                            'tagline' => 'Festive outdoor warmth with marigold garlands, fairy-light canopies, and traditional dholki seating.',
                            'image' => asset('images/themes/mehndi-stage.jpg'),
                            'swatches' => ['#E68A00', '#1E5631', '#F7C948', '#8B2635'],
                        ],
                        [
                            'id' => 'nikkah',
                            'label' => 'Ivory & Champagne',
                            'occasion' => 'Nikkah Ceremony',
                            'tagline' => 'Serene, sunlit romance featuring ivory silk draping, white floral arches, and soft gold accents.',
                            'image' => asset('images/themes/nikkah-ceremony.jpg'),
                            'swatches' => ['#FAF7F0', '#C8A45D', '#E8DFD1', '#141E33'],
                        ],
                        [
                            'id' => 'barat',
                            'label' => 'Crimson & Royal Gold',
                            'occasion' => 'Barat Reception',
                            'tagline' => 'Grand ballroom drama with deep crimson velvet, cascading roses, and warm chandelier glow.',
                            'image' => asset('images/themes/barat-reception.jpg'),
                            'swatches' => ['#7A1C24', '#C8A45D', '#1C1317', '#F2E5D5'],
                        ],
                        [
                            'id' => 'corporate',
                            'label' => 'Midnight & Silver',
                            'occasion' => 'Corporate & Stage Conferences',
                            'tagline' => 'Crisp architectural staging, LED backlighting, and executive table settings built for impact.',
                            'image' => asset('images/service-conference.jpg'),
                            'swatches' => ['#141E33', '#9BA4B5', '#C8A45D', '#F8F5F0'],
                        ],
                    ];
                @endphp

                <div class="d-flex flex-wrap gap-2 mb-4" id="ebMoodTabs" role="tablist" aria-label="Select celebration color theme">
                    @foreach ($moodThemes as $theme)
                        <button type="button"
                                class="btn eb-filter-btn {{ $loop->first ? 'active' : '' }}"
                                data-mood-id="{{ $theme['id'] }}"
                                data-mood-label="{{ $theme['label'] }}"
                                data-mood-occasion="{{ $theme['occasion'] }}"
                                data-mood-tagline="{{ $theme['tagline'] }}"
                                data-mood-image="{{ $theme['image'] }}"
                                data-mood-swatches="{{ json_encode($theme['swatches']) }}">
                            {{ $theme['label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="eb-sidebar-card p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <span class="eb-eyebrow mb-0" id="ebMoodOccasion">{{ $moodThemes[0]['occasion'] }}</span>
                        <div class="d-flex align-items-center gap-2" id="ebMoodSwatches" aria-label="Theme color swatches">
                            @foreach ($moodThemes[0]['swatches'] as $hex)
                                <span class="eb-mood-swatch" style="background-color: {{ $hex }};" title="{{ $hex }}"></span>
                            @endforeach
                        </div>
                    </div>
                    <h3 class="eb-card-title mb-2" id="ebMoodTitle">{{ $moodThemes[0]['label'] }}</h3>
                    <p class="eb-card-desc mb-4" id="ebMoodTagline">{{ $moodThemes[0]['tagline'] }}</p>
                    <a href="{{ route('contact', ['event_type' => $moodThemes[0]['occasion']]) }}" id="ebMoodCta" class="btn eb-btn-gold">
                        I Want This Vibe <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="eb-about-media shadow-sm">
                    <img src="{{ $moodThemes[0]['image'] }}"
                         alt="{{ $moodThemes[0]['label'] }} moodboard preview"
                         class="eb-about-img"
                         id="ebMoodImg">
                </div>
            </div>
        </div>
    </div>
</section>
