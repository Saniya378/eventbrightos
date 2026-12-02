@php
    $isScrollAutoplay = $enableScrollAutoplay ?? false;
    $embedSrc = $isScrollAutoplay
        ? $video['embed_url'] . '?rel=0&enablejsapi=1&playsinline=1&mute=1'
        : $video['embed_url'] . '?rel=0';
@endphp

<article class="eb-card eb-video-card h-100 d-flex flex-column">
    <div class="eb-video-frame-wrap">
        <iframe
            @if ($isScrollAutoplay)
                id="eb-yt-player-{{ $video['id'] }}"
                data-autoplay-on-scroll="true"
                loading="eager"
            @else
                loading="lazy"
            @endif
            src="{{ $embedSrc }}"
            title="{{ $video['title'] }} — Eventbrightos"
            referrerpolicy="strict-origin-when-cross-origin"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
            class="eb-video-iframe"
            data-video-id="{{ $video['id'] }}"
            @if (!empty($video['thumbnail']))
                data-thumbnail="{{ asset($video['thumbnail']) }}"
            @endif>
        </iframe>
        <noscript>
            <div class="eb-video-fallback">
                <i class="bi bi-youtube eb-text-gold fs-1 mb-2"></i>
                <p class="small mb-3">Enable JavaScript to play inline or watch directly on YouTube.</p>
                <a href="{{ $video['watch_url'] }}" target="_blank" rel="noopener noreferrer" class="btn eb-btn-gold eb-btn-sm">
                    Watch on YouTube
                </a>
            </div>
        </noscript>
    </div>
    <div class="eb-card-body d-flex flex-column justify-content-between flex-grow-1">
        <div>
            <p class="eb-eyebrow mb-1">{{ strtoupper($video['category'] ?? 'EVENTBRIGHTOS SHORTS') }}</p>
            <h3 class="eb-card-title fs-5 mb-1">{{ $video['title'] }}</h3>
            @if (!empty($video['source_caption']))
                <p class="eb-card-desc small mb-3">{{ $video['source_caption'] }}</p>
            @endif
        </div>
        <div class="pt-2 border-top eb-border-subtle d-flex align-items-center justify-content-between gap-2">
            <a href="{{ $video['watch_url'] }}"
               target="_blank"
               rel="noopener noreferrer"
               class="eb-card-link d-inline-flex align-items-center gap-1">
                <i class="bi bi-youtube eb-text-gold"></i>
                <span>Watch on YouTube</span>
                <i class="bi bi-box-arrow-up-right ms-1 small"></i>
            </a>
        </div>
    </div>
</article>
