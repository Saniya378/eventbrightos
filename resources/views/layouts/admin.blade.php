<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin — Eventbrightos')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/eventbrightos/eventbrightos-official-brand.jpg') }}">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/eventbrightos.css') }}" rel="stylesheet">
    <style>
        .eb-admin-shell { min-height: 100vh; background-color: var(--eb-cream); }
        .eb-admin-sidebar {
            width: 268px;
            background-color: var(--eb-navy-deep);
            color: var(--eb-white);
            flex-shrink: 0;
        }
        .eb-admin-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            padding: 0.7rem 1rem;
            border-radius: 6px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.18s ease;
        }
        .eb-admin-nav-link:hover,
        .eb-admin-nav-link.active {
            background-color: rgba(200, 164, 93, 0.16);
            color: var(--eb-gold-light);
        }
        .eb-admin-topbar {
            background-color: var(--eb-white);
            border-bottom: 1px solid var(--eb-border);
        }
        .eb-stat-card {
            background-color: var(--eb-white);
            border: 1px solid var(--eb-border);
            border-radius: 6px;
            padding: 1.35rem;
        }
        .eb-stat-value {
            font-family: var(--eb-font-serif);
            font-size: 2rem;
            font-weight: 600;
            color: var(--eb-navy);
            line-height: 1.1;
        }
        @media (max-width: 991.98px) {
            .eb-admin-sidebar { width: 100%; }
        }
    </style>
</head>
<body class="eb-body">
    <div class="d-flex flex-column flex-lg-row eb-admin-shell">
        {{-- Sidebar --}}
        <aside class="eb-admin-sidebar p-3 p-lg-4 d-flex flex-column justify-content-between">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none mb-4 pb-3 border-bottom border-secondary border-opacity-25">
                    <img src="{{ asset('images/eventbrightos/eventbrightos-official-brand.jpg') }}" alt="Eventbrightos" class="rounded-circle flex-shrink-0" width="44" height="44" style="object-fit: cover;">
                    <span class="d-flex flex-column align-items-start lh-sm">
                        <span class="eb-brand-name text-white fs-5">Eventbrightos</span>
                        <span class="badge bg-warning text-dark mt-1" style="font-size: 0.65rem; letter-spacing: 0.08em;">ADMIN</span>
                    </span>
                </a>

                <nav class="d-flex flex-row flex-lg-column flex-wrap gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i><span>Overview</span>
                    </a>
                    <a href="{{ route('admin.analytics') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i><span>Analytics</span>
                    </a>
                    <a href="{{ route('admin.inquiries.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                        <i class="bi bi-envelope-paper"></i><span>Inquiries</span>
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event"></i><span>Events</span>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="bi bi-briefcase"></i><span>Services</span>
                    </a>
                    <a href="{{ route('admin.packages.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i><span>Packages</span>
                    </a>
                    <a href="{{ route('admin.gallery.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                        <i class="bi bi-images"></i><span>Photo Gallery</span>
                    </a>
                    <a href="{{ route('admin.videos.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                        <i class="bi bi-play-btn"></i><span>Video Gallery</span>
                    </a>
                    <a href="{{ route('admin.testimonials.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                        <i class="bi bi-chat-quote"></i><span>Testimonials</span>
                    </a>
                    <a href="{{ route('admin.content.edit') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.content.*') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i><span>Site Content</span>
                    </a>
                    @if (auth()->user()?->role === 'admin')
                        <a href="{{ route('admin.staff.index') }}" class="eb-admin-nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i><span>Staff Accounts</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="pt-4 mt-4 border-top border-secondary border-opacity-25 d-none d-lg-block">
                <a href="{{ route('home') }}" target="_blank" class="eb-admin-nav-link mb-2">
                    <i class="bi bi-box-arrow-up-right"></i><span>View Public Site</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="eb-admin-nav-link w-100 border-0 bg-transparent text-start">
                        <i class="bi bi-box-arrow-right"></i><span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="eb-admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0 fw-semibold" style="color: var(--eb-navy);">@yield('page_title', 'Dashboard')</h1>
                @php
                    $unreadNotifications = auth()->user()?->unreadNotifications()->take(6)->get() ?? collect();
                    $unreadCount = auth()->user()?->unreadNotifications()->count() ?? 0;
                @endphp
                <div class="d-flex align-items-center gap-3">
                    {{-- Notification Bell Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-dark position-relative" type="button" id="ebAdminNotifBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                            <i class="bi bi-bell"></i>
                            @if ($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-0 shadow-sm" aria-labelledby="ebAdminNotifBtn" style="width: 320px; max-width: 90vw;">
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                <span class="small fw-bold" style="color: var(--eb-navy);">Notifications ({{ $unreadCount }})</span>
                                @if ($unreadCount > 0)
                                    <form action="{{ route('admin.notifications.read') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none small">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            <div class="list-group list-group-flush">
                                @forelse ($unreadNotifications as $notif)
                                    <a href="{{ route('admin.inquiries.index') }}" class="list-group-item list-group-item-action py-2 px-3 small">
                                        <div class="fw-semibold">{{ $notif->data['name'] ?? 'New Inquiry' }}</div>
                                        <div class="text-muted">{{ $notif->data['event_type'] ?? '' }} &middot; {{ $notif->data['event_location'] ?? 'Location N/A' }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                    </a>
                                @empty
                                    <div class="p-3 text-center text-muted small">No unread notifications.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Admin Account Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-dark dropdown-toggle d-inline-flex align-items-center gap-2" type="button" id="ebAdminUserMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ auth()->user()?->role === 'admin' ? 'Admin' : (auth()->user()->name ?? 'Staff') }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="ebAdminUserMenu">
                            <li>
                                <a class="dropdown-item small d-flex align-items-center gap-2" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-box-arrow-up-right eb-text-gold"></i>
                                    <span>View Public Site</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item small text-danger d-flex align-items-center gap-2">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @if (session('admin_success'))
                    <div class="alert alert-success border-0 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('admin_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 mb-4" role="alert">
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
