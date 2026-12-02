<footer class="eb-footer" id="footer">
    <div class="container">
        <div class="row g-4 g-lg-5 pb-5 border-bottom eb-border-subtle">
            {{-- Brand Column --}}
            <div class="col-lg-4 col-md-6">
                <a class="eb-brand d-inline-flex align-items-center gap-2 text-decoration-none mb-3" href="{{ route('home') }}">
                    <span class="eb-brand-mark" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" stroke="#C5A059" stroke-width="1.5" stroke-linejoin="round"/>
                            <circle cx="12" cy="12" r="2.2" fill="#C5A059"/>
                        </svg>
                    </span>
                    <span class="d-flex flex-column lh-1">
                        <span class="eb-brand-name">Eventbrightos</span>
                        <span class="eb-brand-tagline">EVENT PLANNING &amp; DESIGN</span>
                    </span>
                </a>
                <p class="eb-footer-desc mt-2 mb-3">
                    Crafting memorable gatherings with intention, thoughtful styling, and organized execution in Gilgit-Baltistan.
                </p>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ config('eventbrightos.facebook_url') }}" target="_blank" rel="noopener noreferrer" class="eb-social-link" aria-label="Eventbrightos Facebook Page">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="{{ config('eventbrightos.youtube_url') }}" target="_blank" rel="noopener noreferrer" class="eb-social-link" aria-label="Eventbrightos YouTube Channel">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="{{ config('eventbrightos.phone_href') }}" class="eb-social-link" aria-label="Call Eventbrightos">
                        <i class="bi bi-telephone"></i>
                    </a>
                    @if (config('eventbrightos.whatsapp_enabled') && config('eventbrightos.whatsapp_number'))
                        <a href="https://wa.me/{{ config('eventbrightos.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="eb-social-link" aria-label="Eventbrightos WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Explore Column --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="eb-footer-heading">Explore</h6>
                <ul class="list-unstyled eb-footer-links mb-0">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('services.index') }}">Services</a></li>
                    <li><a href="{{ route('events.index') }}">Our Events</a></li>
                </ul>
            </div>

            {{-- Discover Column --}}
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="eb-footer-heading">Discover</h6>
                <ul class="list-unstyled eb-footer-links mb-0">
                    <li><a href="{{ route('gallery') }}">Event Gallery</a></li>
                    <li><a href="{{ route('videos') }}">Video Gallery</a></li>
                    <li><a href="{{ route('testimonials') }}">Testimonials</a></li>
                    <li><a href="{{ route('packages') }}">Planning Packages</a></li>
                    <li><a href="{{ route('contact') }}">Book Consultation</a></li>
                </ul>
            </div>

            {{-- Get in Touch Column --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="eb-footer-heading">Get in Touch</h6>
                <ul class="list-unstyled eb-footer-contact mb-0">
                    <li>
                        <i class="bi bi-telephone eb-text-gold"></i>
                        <a href="{{ config('eventbrightos.phone_href') }}" class="text-decoration-none text-reset">{{ config('eventbrightos.phone') }}</a>
                    </li>
                    @if (config('eventbrightos.email'))
                        <li>
                            <i class="bi bi-envelope eb-text-gold"></i>
                            <a href="mailto:{{ config('eventbrightos.email') }}" class="text-decoration-none text-reset">{{ config('eventbrightos.email') }}</a>
                        </li>
                    @endif
                    <li>
                        <i class="bi bi-geo-alt eb-text-gold"></i>
                        <span>{{ config('eventbrightos.location') }}</span>
                    </li>
                    <li>
                        <i class="bi bi-facebook eb-text-gold"></i>
                        <a href="{{ config('eventbrightos.facebook_url') }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-reset">{{ config('eventbrightos.facebook_label') }}</a>
                    </li>
                    <li>
                        <i class="bi bi-youtube eb-text-gold"></i>
                        <a href="{{ config('eventbrightos.youtube_url') }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-reset">{{ config('eventbrightos.youtube_label') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Copyright Bar --}}
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-4 pb-4 gap-2 eb-footer-bottom">
            <p class="mb-0">&copy; {{ date('Y') }} Eventbrightos. All rights reserved.</p>
            <div class="d-flex gap-3">
                <a href="{{ route('contact') }}">Contact Us</a>
                <span>&middot;</span>
                <a href="https://www.facebook.com/eventbrightos.pk" target="_blank" rel="noopener noreferrer">Facebook</a>
            </div>
        </div>
    </div>
</footer>
