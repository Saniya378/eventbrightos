@extends('layouts.admin')

@section('title', 'Overview — Eventbrightos Admin')
@section('page_title', 'Overview')

@section('content')
    {{-- 1. Analytics (Shopify-Style Pastel KPIs + 7-Day Chart) --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="row g-3 h-100">
                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 shadow-sm" style="background-color: #FDF7E2;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #C59B27;">
                                <i class="bi bi-people"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Total Event Requests</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="76" height="36" viewBox="0 0 76 36" fill="none" aria-hidden="true">
                                <path d="M4 30C10 10 18 10 22 24C26 34 34 8 40 20C46 30 54 12 60 18C66 24 70 10 73 14" stroke="#D4A843" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ $stats['total_inquiries'] }}</div>
                                <div class="small text-muted" style="font-size: 0.72rem;">All bookings</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 shadow-sm" style="background-color: #F3EEFC;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #6B46C1;">
                                <i class="bi bi-check2-circle"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Confirmed Events</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="76" height="36" viewBox="0 0 76 36" fill="none" aria-hidden="true">
                                <line x1="8" y1="32" x2="8" y2="12" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="20" y1="32" x2="20" y2="20" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="32" y1="32" x2="32" y2="8" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="44" y1="32" x2="44" y2="16" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="56" y1="32" x2="56" y2="6" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="68" y1="32" x2="68" y2="18" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ $stats['confirmed_inquiries'] }}</div>
                                <div class="small text-muted" style="font-size: 0.72rem;">{{ $stats['conversion_rate'] }}% confirmed</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 shadow-sm" style="background-color: #EEF4FD;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #2B59C3;">
                                <i class="bi bi-hourglass-split"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Pending Events</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="76" height="36" viewBox="0 0 76 36" fill="none" aria-hidden="true">
                                <polyline points="4,30 18,18 30,24 44,8 58,20 72,14" stroke="#2B59C3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ $stats['pending_inquiries'] }}</div>
                                <div class="small text-muted" style="font-size: 0.72rem;">Awaiting review</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 shadow-sm" style="background-color: #FDF0EF;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #C53030;">
                                <i class="bi bi-x-circle"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Rejected / Closed</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="76" height="36" viewBox="0 0 76 36" fill="none" aria-hidden="true">
                                <rect x="6" y="16" width="6" height="16" rx="3" fill="#C53030" fill-opacity="0.7"/>
                                <rect x="20" y="8" width="6" height="24" rx="3" fill="#C53030" fill-opacity="0.4"/>
                                <rect x="34" y="12" width="6" height="20" rx="3" fill="#C53030" fill-opacity="0.85"/>
                                <rect x="48" y="20" width="6" height="12" rx="3" fill="#C53030" fill-opacity="0.5"/>
                                <rect x="62" y="10" width="6" height="22" rx="3" fill="#C53030" fill-opacity="0.9"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ $stats['rejected_inquiries'] }}</div>
                                <div class="small text-muted" style="font-size: 0.72rem;">Declined or archived</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="bg-white rounded-4 p-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h2 class="h6 fw-bold mb-0" style="color: #141E33;">Analytics (Last 7 Days)</h2>
                        <span class="small text-muted">Total vs Confirmed events</span>
                    </div>
                    <a href="{{ route('admin.analytics') }}" class="eb-text-link small">Open Full Analytics <i class="bi bi-arrow-right ms-1"></i></a>
                </div>

                @php
                    $countPoints = count($chartPoints);
                    $maxVal = max(1, collect($chartPoints)->max('count'));
                    $svgW = 520;
                    $svgH = 165;
                    $padL = 28;
                    $padR = 14;
                    $padT = 14;
                    $padB = 24;
                    $plotW = $svgW - $padL - $padR;
                    $plotH = $svgH - $padT - $padB;
                    $totalCoords = [];
                    $confCoords = [];
                    foreach ($chartPoints as $idx => $pt) {
                        $x = $countPoints > 1 ? $padL + ($idx / ($countPoints - 1)) * $plotW : $padL + ($plotW / 2);
                        $y1 = $padT + $plotH - (($pt['count'] / $maxVal) * $plotH);
                        $y2 = $padT + $plotH - (($pt['confirmed'] / $maxVal) * $plotH);
                        $totalCoords[] = ['x' => round($x, 1), 'y' => round($y1, 1), 'label' => $pt['label'], 'count' => $pt['count']];
                        $confCoords[] = ['x' => round($x, 1), 'y' => round($y2, 1), 'count' => $pt['confirmed']];
                    }
                    $lineTotal = implode(' ', array_map(fn ($c) => "{$c['x']},{$c['y']}", $totalCoords));
                    $lineConf = implode(' ', array_map(fn ($c) => "{$c['x']},{$c['y']}", $confCoords));
                @endphp

                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-100" style="height: 175px;" role="img" aria-label="7-day inquiries chart">
                    @for ($g = 0; $g <= 3; $g++)
                        @php $gy = $padT + ($g / 3) * $plotH; @endphp
                        <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="#F0ECE4"/>
                    @endfor
                    <polyline fill="none" stroke="#141E33" stroke-width="2.2" stroke-linejoin="round" points="{{ $lineTotal }}"/>
                    <polyline fill="none" stroke="#D4A843" stroke-width="2.2" stroke-linejoin="round" points="{{ $lineConf }}"/>
                    @foreach ($totalCoords as $c)
                        <circle cx="{{ $c['x'] }}" cy="{{ $c['y'] }}" r="3" fill="#141E33"><title>{{ $c['label'] }}: {{ $c['count'] }}</title></circle>
                        <text x="{{ $c['x'] }}" y="{{ $svgH - 4 }}" text-anchor="middle" font-size="10" fill="#646D7E">{{ $c['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </div>
    </div>

    {{-- 2. Inquiries --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;"><i class="bi bi-envelope-paper eb-text-gold me-2"></i>Inquiries</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="eb-text-link small">Manage Inquiries <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        @if ($recentInquiries->isEmpty())
            <p class="text-muted small mb-0">No inquiries submitted yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="text-muted">
                        <tr>
                            <th>Client</th>
                            <th>Phone</th>
                            <th>Event Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentInquiries as $inquiry)
                            <tr>
                                <td class="fw-semibold">{{ $inquiry->name }}</td>
                                <td>{{ $inquiry->phone }}</td>
                                <td>{{ $inquiry->event_type }}</td>
                                <td>{{ $inquiry->event_location ?? '—' }}</td>
                                <td><span class="badge bg-light text-dark border text-capitalize">{{ $inquiry->status }}</span></td>
                                <td class="text-muted">{{ $inquiry->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- 3. Events --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;"><i class="bi bi-calendar-event eb-text-gold me-2"></i>Events ({{ $stats['published_events'] }} Published)</h2>
            <a href="{{ route('admin.events.index') }}" class="eb-text-link small">Manage Events <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3">
            @forelse ($events as $event)
                <div class="col-sm-6 col-lg-3">
                    <div class="border rounded-3 p-2 h-100 small">
                        <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="rounded mb-2 w-100" style="height: 100px; object-fit: cover;">
                        <div class="fw-semibold text-truncate">{{ $event->title }}</div>
                        <div class="text-muted">{{ $event->category }}</div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-muted small mb-0">No events added yet.</p></div>
            @endforelse
        </div>
    </div>

    {{-- 4. Services --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;"><i class="bi bi-briefcase eb-text-gold me-2"></i>Services ({{ $stats['published_services'] }} Published)</h2>
            <a href="{{ route('admin.services.index') }}" class="eb-text-link small">Manage Services <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3">
            @forelse ($services as $service)
                <div class="col-sm-6 col-lg-4">
                    <div class="d-flex align-items-center gap-3 border rounded-3 p-2 small h-100">
                        <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" class="rounded" style="width: 56px; height: 48px; object-fit: cover;">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $service->title }}</div>
                            <div class="text-muted">{{ $service->category }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-muted small mb-0">No services added yet.</p></div>
            @endforelse
        </div>
    </div>

    {{-- 5. Packages --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;"><i class="bi bi-box-seam eb-text-gold me-2"></i>Packages ({{ $stats['published_packages'] }} Published)</h2>
            <a href="{{ route('admin.packages.index') }}" class="eb-text-link small">Manage Packages <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3">
            @forelse ($packages as $pkg)
                <div class="col-md-4">
                    <div class="border rounded-3 p-3 small h-100">
                        <div class="fw-semibold">{{ $pkg->name }}</div>
                        <div class="eb-text-gold fw-semibold mb-1">{{ $pkg->pricing_label }}</div>
                        <div class="text-muted">{{ \Illuminate\Support\Str::limit($pkg->summary, 80) }}</div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-muted small mb-0">No packages added yet.</p></div>
            @endforelse
        </div>
    </div>

    {{-- 6. Photo Gallery --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;"><i class="bi bi-images eb-text-gold me-2"></i>Photo Gallery ({{ $stats['gallery_items'] }} Visible)</h2>
            <a href="{{ route('admin.gallery.index') }}" class="eb-text-link small">Manage Photo Gallery <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        @if ($galleryItems->isEmpty())
            <p class="text-muted small mb-0">No gallery photos uploaded yet.</p>
        @else
            <div class="row g-2">
                @foreach ($galleryItems as $item)
                    <div class="col-4 col-sm-2">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->label }}" class="rounded w-100" style="height: 82px; object-fit: cover;">
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- 7. Video Gallery --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;"><i class="bi bi-play-btn eb-text-gold me-2"></i>Video Gallery ({{ $stats['videos'] }} Published)</h2>
            <a href="{{ route('admin.videos.index') }}" class="eb-text-link small">Manage Video Gallery <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-2">
            @forelse ($videos as $vid)
                <div class="col-sm-6 col-lg-3">
                    <div class="border rounded-3 p-2 small">
                        <div class="fw-semibold text-truncate">{{ $vid->title }}</div>
                        <div class="text-muted">{{ $vid->category }} &middot; {{ $vid->youtube_id }}</div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-muted small mb-0">No videos added yet.</p></div>
            @endforelse
        </div>
    </div>
@endsection
