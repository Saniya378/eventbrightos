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
});
