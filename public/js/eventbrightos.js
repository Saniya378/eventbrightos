document.addEventListener('DOMContentLoaded', function () {
    const navbarWrapper = document.querySelector('.eb-navbar-wrapper');
    const navLinks = document.querySelectorAll('.eb-nav-link');
    const navCollapse = document.getElementById('ebMainNav');

    // Add subtle shadow to sticky navbar on scroll
    function handleNavbarScroll() {
        if (!navbarWrapper) return;
        if (window.scrollY > 24) {
            navbarWrapper.classList.add('is-scrolled');
        } else {
            navbarWrapper.classList.remove('is-scrolled');
        }
    }

    window.addEventListener('scroll', handleNavbarScroll, { passive: true });
    handleNavbarScroll();

    // Update active nav link & close mobile collapse on click (skip dropdown toggles)
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            if (this.classList.contains('dropdown-toggle')) {
                return;
            }

            navLinks.forEach(function (item) {
                item.classList.remove('active');
            });
            this.classList.add('active');

            if (navCollapse && navCollapse.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                if (bsCollapse) {
                    bsCollapse.hide();
                }
            }
        });
    });

    // Close mobile navbar when selecting a dropdown item
    document.querySelectorAll('.eb-dropdown-item').forEach(function (item) {
        item.addEventListener('click', function () {
            if (navCollapse && navCollapse.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                if (bsCollapse) {
                    bsCollapse.hide();
                }
            }
        });
    });

    // Consultation modal form feedback
    const consultationForm = document.getElementById('ebConsultationForm');
    const formFeedback = document.getElementById('ebFormFeedback');

    if (consultationForm && formFeedback) {
        consultationForm.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!consultationForm.checkValidity()) {
                consultationForm.classList.add('was-validated');
                return;
            }

            formFeedback.classList.remove('d-none');
            consultationForm.reset();
            consultationForm.classList.remove('was-validated');
        });
    }

    // Gallery category filtering
    const filterButtons = document.querySelectorAll('.eb-filter-btn');
    const galleryCols = document.querySelectorAll('.eb-gallery-col');

    if (filterButtons.length && galleryCols.length) {
        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const filter = this.getAttribute('data-filter');

                filterButtons.forEach(function (b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');

                galleryCols.forEach(function (col) {
                    const category = col.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        col.classList.remove('d-none');
                    } else {
                        col.classList.add('d-none');
                    }
                });
            });
        });
    }

    // Gallery lightbox modal population & cleanup
    const lightboxModal = document.getElementById('ebGalleryLightbox');
    const lightboxTriggers = document.querySelectorAll('.eb-lightbox-trigger');
    const lightboxImg = document.getElementById('ebLightboxImg');
    const lightboxTitle = document.getElementById('ebLightboxTitle');
    const lightboxTag = document.getElementById('ebLightboxTag');

    if (lightboxTriggers.length && lightboxImg && lightboxTitle && lightboxTag) {
        lightboxTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                lightboxImg.src = this.getAttribute('data-img') || '';
                lightboxImg.alt = this.getAttribute('data-title') || '';
                lightboxTitle.textContent = this.getAttribute('data-title') || '';
                lightboxTag.textContent = this.getAttribute('data-tag') || '';
            });
        });
    }

    if (lightboxModal && lightboxImg) {
        lightboxModal.addEventListener('hidden.bs.modal', function () {
            lightboxImg.src = '';
            lightboxImg.alt = '';
        });
    }

    // Graceful fallback if YouTube iframe fails to load (e.g. blocked or offline)
    const videoIframes = document.querySelectorAll('.eb-video-iframe:not([data-autoplay-on-scroll="true"])');
    videoIframes.forEach(function (iframe) {
        iframe.addEventListener('error', function () {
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
        });
    });

    // Live Search & Category Dropdown Filter on /services
    const serviceSearch = document.getElementById('ebServiceSearch');
    const serviceCategory = document.getElementById('ebServiceCategory');
    const serviceCols = document.querySelectorAll('.eb-service-col');
    const serviceEmpty = document.getElementById('ebServicesEmpty');
    const serviceClearBtn = document.getElementById('ebServicesClearBtn');

    function filterServices() {
        if (!serviceCols.length) return;
        const q = (serviceSearch ? serviceSearch.value : '').trim().toLowerCase();
        const cat = (serviceCategory ? serviceCategory.value : '').trim().toLowerCase();
        let visibleCount = 0;

        serviceCols.forEach(function (col) {
            const colCat = col.getAttribute('data-category') || '';
            const colText = col.getAttribute('data-search') || '';
            const matches = (!cat || colCat === cat) && (!q || colText.includes(q));
            col.classList.toggle('d-none', !matches);
            if (matches) visibleCount++;
        });

        if (serviceEmpty) {
            serviceEmpty.classList.toggle('d-none', visibleCount > 0);
        }
    }

    if (serviceSearch) {
        serviceSearch.addEventListener('input', filterServices);
    }
    if (serviceCategory) {
        serviceCategory.addEventListener('change', filterServices);
    }
    if (serviceClearBtn) {
        serviceClearBtn.addEventListener('click', function () {
            if (serviceSearch) serviceSearch.value = '';
            if (serviceCategory) serviceCategory.value = '';
            filterServices();
        });
    }

    // Homepage Interactive Occasion Filter Pills
    var homeFilterBtns = document.querySelectorAll('#homeServiceFilters [data-home-category]');
    var homeServiceCols = document.querySelectorAll('.eb-home-service-col');
    if (homeFilterBtns.length > 0 && homeServiceCols.length > 0) {
        homeFilterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var selected = btn.getAttribute('data-home-category');
                homeFilterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');

                homeServiceCols.forEach(function (col) {
                    var cat = col.getAttribute('data-category') || '';
                    var isFeatured = col.getAttribute('data-featured') === 'true';
                    var show = selected === 'all'
                        || (selected === 'featured' && isFeatured)
                        || (selected !== 'featured' && cat.toLowerCase() === selected.toLowerCase());
                    col.classList.toggle('d-none', !show);
                });
            });
        });
    }

    // Scroll-reveal animations for editorial sections & cards
    var revealElements = document.querySelectorAll('.eb-reveal');
    if (revealElements.length > 0) {
        var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealElements.forEach(function (el) {
                el.classList.add('is-visible');
            });
        } else {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -36px 0px'
            });

            revealElements.forEach(function (el) {
                revealObserver.observe(el);
            });
        }
    }

    // Before & After Venue Transformation Slider
    var compareRange = document.getElementById('ebCompareRange');
    var compareBefore = document.getElementById('ebCompareBefore');
    var compareDivider = document.getElementById('ebCompareDivider');
    if (compareRange && compareBefore && compareDivider) {
        var updateCompare = function (val) {
            var pct = Math.max(5, Math.min(95, Number(val)));
            compareBefore.style.clipPath = 'inset(0 ' + (100 - pct) + '% 0 0)';
            compareDivider.style.left = pct + '%';
        };
        compareRange.addEventListener('input', function () {
            updateCompare(compareRange.value);
        });
        updateCompare(compareRange.value);
    }

    // Interactive Theme & Moodboard Switcher
    var moodButtons = document.querySelectorAll('#ebMoodTabs [data-mood-id]');
    if (moodButtons.length > 0) {
        var moodImg = document.getElementById('ebMoodImg');
        var moodTitle = document.getElementById('ebMoodTitle');
        var moodOccasion = document.getElementById('ebMoodOccasion');
        var moodTagline = document.getElementById('ebMoodTagline');
        var moodSwatches = document.getElementById('ebMoodSwatches');
        var moodCta = document.getElementById('ebMoodCta');

        moodButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                moodButtons.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');

                var occasion = btn.getAttribute('data-mood-occasion') || '';
                if (moodImg) moodImg.src = btn.getAttribute('data-mood-image') || '';
                if (moodTitle) moodTitle.textContent = btn.getAttribute('data-mood-label') || '';
                if (moodOccasion) moodOccasion.textContent = occasion;
                if (moodTagline) moodTagline.textContent = btn.getAttribute('data-mood-tagline') || '';
                if (moodCta) moodCta.href = '/contact?event_type=' + encodeURIComponent(occasion);

                if (moodSwatches) {
                    var swatches = [];
                    try { swatches = JSON.parse(btn.getAttribute('data-mood-swatches') || '[]'); } catch (e) {}
                    moodSwatches.innerHTML = '';
                    swatches.forEach(function (hex) {
                        var dot = document.createElement('span');
                        dot.className = 'eb-mood-swatch';
                        dot.style.backgroundColor = hex;
                        dot.title = hex;
                        moodSwatches.appendChild(dot);
                    });
                }
            });
        });
    }

    // Interactive Event Budget & Package Estimator
    var estOccasion = document.getElementById('ebEstOccasion');
    var estGuests = document.getElementById('ebEstGuestsRange');
    var estPrice = document.getElementById('ebEstPrice');
    var estBookLink = document.getElementById('ebEstBookLink');
    if (estOccasion && estGuests && estPrice) {
        var estGuestsVal = document.getElementById('ebEstGuestsVal');
        var estGuestBadge = document.getElementById('ebEstGuestBadge');
        var estPackageName = document.getElementById('ebEstPackageName');
        var estTiers = document.querySelectorAll('input[name="ebEstTier"]');
        var estAddons = document.querySelectorAll('.eb-est-addon');

        var recalcBudget = function () {
            var opt = estOccasion.options[estOccasion.selectedIndex];
            var base = Number(opt ? opt.getAttribute('data-base') : 200000);
            var guests = Number(estGuests.value || 200);
            var tierMult = 1;
            var tierLabel = 'Signature Full Styling';
            estTiers.forEach(function (t) {
                if (t.checked) {
                    tierMult = Number(t.value || 1);
                    tierLabel = t.getAttribute('data-label') || tierLabel;
                }
            });

            var addonsCost = 0;
            var selectedServices = [];
            estAddons.forEach(function (a) {
                if (a.checked) {
                    addonsCost += Number(a.getAttribute('data-cost') || 0);
                    selectedServices.push(a.value);
                }
            });

            var guestFactor = 0.65 + (guests / 450);
            var low = Math.round(((base * guestFactor * tierMult) + addonsCost) / 2500) * 2500;
            var high = Math.round((low * 1.25) / 2500) * 2500;
            var rangeStr = 'Rs. ' + low.toLocaleString() + ' – ' + high.toLocaleString();

            estPrice.textContent = rangeStr;
            if (estGuestsVal) estGuestsVal.textContent = guests + ' Guests';
            if (estGuestBadge) estGuestBadge.textContent = String(guests);
            if (estPackageName) estPackageName.textContent = tierLabel;

            if (estBookLink) {
                var params = new URLSearchParams();
                params.set('event_type', estOccasion.value);
                params.set('expected_guests', String(guests));
                params.set('estimated_budget', rangeStr + ' (' + tierLabel + ')');
                selectedServices.forEach(function (srv) {
                    params.append('services[]', srv);
                });
                estBookLink.href = '/contact?' + params.toString();
            }
        };

        estOccasion.addEventListener('change', recalcBudget);
        estGuests.addEventListener('input', recalcBudget);
        estTiers.forEach(function (t) { t.addEventListener('change', recalcBudget); });
        estAddons.forEach(function (a) { a.addEventListener('change', recalcBudget); });
        recalcBudget();
    }
});
