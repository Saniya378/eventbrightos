<header class="eb-navbar-wrapper sticky-top">
    <nav class="navbar navbar-expand-lg eb-navbar" aria-label="Primary Navigation">
        <div class="container">
            {{-- Brand Logo --}}
            <a class="navbar-brand eb-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/eventbrightos/eventbrightos-official-brand.jpg') }}"
                     alt="Eventbrightos Official Logo"
                     class="rounded-circle eb-brand-logo-img"
                     width="44"
                     height="44">
                <span class="d-flex flex-column lh-1">
                    <span class="eb-brand-name">Eventbrightos</span>
                    <span class="eb-brand-tagline">EVENT PLANNING &amp; DESIGN</span>
                </span>
            </a>

            {{-- Mobile Toggle --}}
            <button class="navbar-toggler eb-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#ebMainNav" aria-controls="ebMainNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-3"></i>
            </button>

            {{-- Center Navigation Links & Right CTA --}}
            <div class="collapse navbar-collapse" id="ebMainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2 gap-xl-3 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link eb-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link eb-nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link eb-nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">Our Events</a>
                    </li>
                    @php
                        $galleryLabel = 'Gallery';
                        if (request()->routeIs('gallery')) {
                            $galleryLabel = 'Photo Gallery';
                        } elseif (request()->routeIs('videos')) {
                            $galleryLabel = 'Video Gallery';
                        }

                        $exploreLabel = 'Explore';
                        if (request()->routeIs('about')) {
                            $exploreLabel = 'About Us';
                        } elseif (request()->routeIs('packages')) {
                            $exploreLabel = 'Packages';
                        } elseif (request()->routeIs('testimonials*')) {
                            $exploreLabel = 'Client Reviews';
                        }
                    @endphp
                    <li class="nav-item dropdown">
                        <a class="nav-link eb-nav-link dropdown-toggle {{ request()->routeIs('gallery', 'videos') ? 'active' : '' }}"
                           href="#"
                           id="ebGalleryDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            {{ $galleryLabel }}
                        </a>
                        <ul class="dropdown-menu eb-dropdown-menu" aria-labelledby="ebGalleryDropdown">
                            <li>
                                <a class="dropdown-item eb-dropdown-item {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">
                                    <i class="bi bi-images me-2 eb-text-gold"></i>Photo Gallery
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item eb-dropdown-item {{ request()->routeIs('videos') ? 'active' : '' }}" href="{{ route('videos') }}">
                                    <i class="bi bi-play-btn me-2 eb-text-gold"></i>Video Gallery
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link eb-nav-link dropdown-toggle {{ request()->routeIs('about', 'packages', 'testimonials*') ? 'active' : '' }}"
                           href="#"
                           id="ebExploreDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            {{ $exploreLabel }}
                        </a>
                        <ul class="dropdown-menu eb-dropdown-menu" aria-labelledby="ebExploreDropdown">
                            <li>
                                <a class="dropdown-item eb-dropdown-item {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                    <i class="bi bi-stars me-2 eb-text-gold"></i>About Us
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item eb-dropdown-item {{ request()->routeIs('packages') ? 'active' : '' }}" href="{{ route('packages') }}">
                                    <i class="bi bi-box-seam me-2 eb-text-gold"></i>Packages
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item eb-dropdown-item {{ request()->routeIs('testimonials*') ? 'active' : '' }}" href="{{ route('testimonials') }}">
                                    <i class="bi bi-chat-quote me-2 eb-text-gold"></i>Client Reviews
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link eb-nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center mt-3 mt-lg-0 flex-shrink-0">
                    <a href="{{ route('contact') }}" class="btn eb-btn-gold eb-btn-sm text-nowrap">
                        Book Consultation <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
