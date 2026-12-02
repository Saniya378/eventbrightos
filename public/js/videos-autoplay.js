document.addEventListener('DOMContentLoaded', function () {
    const iframes = Array.from(document.querySelectorAll('iframe[data-autoplay-on-scroll="true"]'));
    if (!iframes.length) return;

    const players = {};
    const readyPlayers = {};
    const visibleIds = new Set();
    const userPausedIds = new Set();
    let activeId = null;
    let observer = null;

    function showFallback(iframe) {
        const wrap = iframe.closest('.eb-video-frame-wrap');
        const card = iframe.closest('.eb-video-card');
        const watchLink = card ? card.querySelector('a[href*="youtube.com"]') : null;
        const thumbUrl = iframe.getAttribute('data-thumbnail');
        const titleText = iframe.getAttribute('title') || 'Eventbrightos Video';
        if (!wrap || wrap.querySelector('.eb-video-fallback')) return;

        const fallback = document.createElement('div');
        fallback.className = 'eb-video-fallback';
        fallback.innerHTML =
            (thumbUrl ? '<img src="' + thumbUrl + '" alt="' + titleText + '" class="eb-video-fallback-img">' : '') +
            '<div class="eb-video-fallback-content">' +
            '<i class="bi bi-youtube eb-text-gold fs-1 mb-2 d-block" aria-hidden="true"></i>' +
            '<p class="small mb-3">This video can be watched directly on YouTube.</p>' +
            (watchLink
                ? '<a href="' + watchLink.href + '" target="_blank" rel="noopener noreferrer" class="btn eb-btn-gold eb-btn-sm">Watch on YouTube</a>'
                : '') +
            '</div>';
        wrap.appendChild(fallback);
    }

    function pauseOtherPlayers(currentId) {
        Object.keys(players).forEach(function (id) {
            if (id !== currentId && readyPlayers[id]) {
                try {
                    players[id].pauseVideo();
                } catch (e) {
                    // Ignore transient player state errors
                }
            }
        });
    }

    function playSingleVideo(id) {
        if (!readyPlayers[id] || !players[id]) return;
        pauseOtherPlayers(id);
        activeId = id;

        try {
            if (typeof players[id].mute === 'function') {
                players[id].mute();
            }
            players[id].playVideo();
        } catch (e) {
            // Ignore autoplay rejection if browser blocks it
        }
    }

    function pauseVideo(id) {
        if (!readyPlayers[id] || !players[id]) return;
        try {
            players[id].pauseVideo();
        } catch (e) {
            // Ignore transient player state errors
        }
        if (activeId === id) {
            activeId = null;
        }
    }

    function playNextVisible(excludedId) {
        for (const candidateId of visibleIds) {
            if (candidateId !== excludedId && !userPausedIds.has(candidateId) && readyPlayers[candidateId]) {
                playSingleVideo(candidateId);
                break;
            }
        }
    }

    function setupIntersectionObserver() {
        if (!('IntersectionObserver' in window)) return;

        observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    const id = entry.target.getAttribute('data-video-id');
                    if (!id) return;

                    if (entry.isIntersecting && entry.intersectionRatio >= 0.6) {
                        visibleIds.add(id);
                        if (!userPausedIds.has(id) && activeId !== id) {
                            playSingleVideo(id);
                        }
                    } else if (!entry.isIntersecting || entry.intersectionRatio < 0.25) {
                        visibleIds.delete(id);
                        userPausedIds.delete(id);
                        if (activeId === id) {
                            pauseVideo(id);
                            playNextVisible(id);
                        } else {
                            pauseVideo(id);
                        }
                    }
                });
            },
            {
                threshold: [0.25, 0.6],
            }
        );

        iframes.forEach(function (iframe) {
            observer.observe(iframe);
        });
    }

    function initPlayers() {
        iframes.forEach(function (iframe) {
            const id = iframe.getAttribute('data-video-id');
            if (!id || !iframe.id) return;

            players[id] = new window.YT.Player(iframe.id, {
                events: {
                    onReady: function () {
                        readyPlayers[id] = true;
                        if (visibleIds.has(id) && !userPausedIds.has(id) && activeId === null) {
                            playSingleVideo(id);
                        }
                    },
                    onStateChange: function (event) {
                        if (!window.YT || !window.YT.PlayerState) return;

                        if (event.data === window.YT.PlayerState.PLAYING) {
                            userPausedIds.delete(id);
                            if (activeId !== id) {
                                pauseOtherPlayers(id);
                                activeId = id;
                            }
                        } else if (event.data === window.YT.PlayerState.PAUSED) {
                            if (visibleIds.has(id) && activeId === id) {
                                userPausedIds.add(id);
                            }
                        }
                    },
                    onError: function () {
                        readyPlayers[id] = false;
                        if (activeId === id) {
                            activeId = null;
                        }
                        showFallback(iframe);
                    },
                },
            });
        });

        setupIntersectionObserver();
    }

    // Load YouTube IFrame Player API
    if (window.YT && typeof window.YT.Player === 'function') {
        initPlayers();
    } else {
        const prevReady = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = function () {
            if (typeof prevReady === 'function') {
                prevReady();
            }
            initPlayers();
        };

        const tag = document.createElement('script');
        tag.src = 'https://www.youtube.com/iframe_api';
        tag.async = true;
        tag.onerror = function () {
            iframes.forEach(showFallback);
        };
        document.head.appendChild(tag);
    }
});
