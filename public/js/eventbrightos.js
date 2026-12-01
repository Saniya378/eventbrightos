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

    // Update active nav link & close mobile collapse on click
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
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

    // Gallery lightbox modal population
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
});
