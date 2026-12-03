<section class="eb-section eb-bg-white" id="video-gallery">
    <div class="container">
        <div class="row align-items-end mb-5 g-3 eb-reveal">
            <div class="col-lg-8">
                <p class="eb-eyebrow mb-2">VIDEO HIGHLIGHTS</p>
                <h2 class="eb-section-title mb-2">Eventbrightos in motion.</h2>
                <p class="eb-section-subtitle mb-0">
                    Explore featured YouTube Shorts from our official channel, or open the full video gallery.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('videos') }}" class="eb-text-link">
                    View all videos <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($featuredVideos as $video)
                <div class="col-sm-6 col-lg-4">
                    @include('partials.video-card', ['video' => $video])
                </div>
            @endforeach
        </div>
    </div>
</section>
