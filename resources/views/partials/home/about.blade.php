<section class="eb-section eb-bg-cream" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            {{-- Left Column: Ballroom Photograph --}}
            <div class="col-lg-6 eb-reveal">
                <div class="eb-about-media">
                    <img src="{{ asset('images/about-ballroom.jpg') }}" alt="Elegant ballroom set with round banquet tables and chandeliers" class="eb-about-img" loading="lazy">
                </div>
            </div>

            {{-- Right Column: Editorial Copy --}}
            <div class="col-lg-6">
                <p class="eb-eyebrow mb-2">ABOUT EVENTBRIGHTOS</p>
                <h2 class="eb-section-title mb-4">
                    A passion for events.<br>
                    A commitment to you.
                </h2>

                <p class="eb-body-copy mb-3">
                    We believe the best events feel effortless for the host and unforgettable for every guest. Whether orchestrating an executive summit or an intimate candlelit celebration, our team pairs creative direction with disciplined logistics.
                </p>
                <p class="eb-body-copy mb-4">
                    From venue scouting and spatial styling to vendor curation and on-site production, we handle every detail with calm precision—so you can be fully present in the moment.
                </p>

                <p class="eb-about-highlight mb-4">
                    CRAFTED WITH INTENTION, PERSONALIZED TO YOUR STORY, AND EXECUTED WITHOUT STRESS.
                </p>

                <div class="mb-4">
                    <a href="{{ route('about') }}" class="btn eb-btn-outline-dark">
                        Our story &amp; process <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="eb-about-badge d-inline-flex align-items-center gap-2">
                    <i class="bi bi-award eb-text-gold"></i>
                    <span>Dedicated planning team from first sketch to final toast.</span>
                </div>
            </div>
        </div>
    </div>
</section>
