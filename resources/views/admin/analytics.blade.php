@extends('layouts.admin')

@section('title', 'Analytics — Admin')
@section('page_title', 'Analytics')

@section('content')
    {{-- Filter & Export Bar --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div class="d-flex flex-wrap gap-2">
            @foreach (['7d' => 'Last 7 Days', '30d' => 'Last 30 Days', '90d' => 'Last 90 Days', 'all' => 'All Time'] as $key => $label)
                <a href="{{ route('admin.analytics', ['range' => $key]) }}"
                   class="btn btn-sm rounded-pill px-3 {{ $range === $key ? 'eb-btn-gold' : 'btn-outline-secondary bg-white border' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('admin.inquiries.export') }}" class="btn btn-sm bg-white border rounded-pill px-3">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
    </div>

    {{-- Period-over-Period Comparison Strip: Today vs Yesterday, This Week vs Last Week, This Month vs Last Month --}}
    <div class="row g-3 mb-4">
        @foreach ($periodComparisons as $period)
            <div class="col-md-4">
                <div class="bg-white rounded-4 p-3 border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold" style="color: #141E33;">{{ $period['title'] }}</span>
                        <span class="badge {{ $period['delta'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                            {{ $period['delta'] >= 0 ? '↗ +' : '↘ ' }}{{ $period['delta'] }}%
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $period['current_label'] }}</div>
                            <div class="h4 fw-bold mb-0" style="color: #141E33;">{{ $period['current'] }}</div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $period['previous_label'] }}</div>
                            <div class="h5 fw-semibold text-muted mb-0">{{ $period['previous'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Top Row: 2x2 Pastel KPI Cards (Left) + Top Event Categories Table (Right) --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="row g-3 h-100">
                {{-- Card 1: Total Inquiries (Soft Cream/Amber) --}}
                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 border-0 shadow-sm" style="background-color: #FDF7E2;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #C59B27;">
                                <i class="bi bi-people"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Total Event Requests</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="78" height="40" viewBox="0 0 78 40" fill="none" aria-hidden="true">
                                <path d="M4 32C10 10 18 10 22 26C26 38 34 8 40 22C46 34 54 12 60 20C66 28 70 10 74 14" stroke="#D4A843" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ number_format($summary['total_inquiries']) }}</div>
                                <div class="small fw-semibold {{ $summary['total_delta'] >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.74rem;">
                                    {{ $summary['total_delta'] >= 0 ? '↗ +' : '↘ ' }}{{ $summary['total_delta'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Confirmed Bookings (Soft Lavender) --}}
                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 border-0 shadow-sm" style="background-color: #F3EEFC;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #6B46C1;">
                                <i class="bi bi-check2-circle"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Confirmed Events</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="78" height="40" viewBox="0 0 78 40" fill="none" aria-hidden="true">
                                <line x1="8" y1="36" x2="8" y2="14" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="20" y1="36" x2="20" y2="22" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="32" y1="36" x2="32" y2="10" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="44" y1="36" x2="44" y2="18" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="56" y1="36" x2="56" y2="8" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                                <line x1="68" y1="36" x2="68" y2="20" stroke="#553C9A" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ number_format($summary['confirmed_inquiries']) }}</div>
                                <div class="small fw-semibold {{ $summary['confirmed_delta'] >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.74rem;">
                                    {{ $summary['confirmed_delta'] >= 0 ? '↗ +' : '↘ ' }}{{ $summary['confirmed_delta'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Quoted Pipeline / Leads (Soft Sky Blue) --}}
                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 border-0 shadow-sm" style="background-color: #EEF4FD;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #2B59C3;">
                                <i class="bi bi-file-earmark-text"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Quoted Events</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="78" height="40" viewBox="0 0 78 40" fill="none" aria-hidden="true">
                                <polyline points="4,34 18,22 30,28 44,10 58,24 74,16" stroke="#2B59C3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ number_format($summary['quoted_inquiries']) }}</div>
                                <div class="small fw-semibold text-muted" style="font-size: 0.74rem;">
                                    {{ $summary['conversion_rate'] }}% conv.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 4: Pending Inquiries (Soft Blush Rose) --}}
                <div class="col-sm-6">
                    <div class="rounded-4 p-3 h-100 border-0 shadow-sm" style="background-color: #FDF0EF;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; color: #C53030;">
                                <i class="bi bi-hourglass-split"></i>
                            </span>
                            <span class="small fw-semibold" style="color: #141E33;">Pending Events</span>
                        </div>
                        <div class="d-flex align-items-end justify-content-between">
                            <svg width="78" height="40" viewBox="0 0 78 40" fill="none" aria-hidden="true">
                                <rect x="6" y="18" width="6" height="18" rx="3" fill="#C53030" fill-opacity="0.7"/>
                                <rect x="20" y="10" width="6" height="26" rx="3" fill="#C53030" fill-opacity="0.4"/>
                                <rect x="34" y="14" width="6" height="22" rx="3" fill="#C53030" fill-opacity="0.85"/>
                                <rect x="48" y="22" width="6" height="14" rx="3" fill="#C53030" fill-opacity="0.5"/>
                                <rect x="62" y="12" width="6" height="24" rx="3" fill="#C53030" fill-opacity="0.9"/>
                            </svg>
                            <div class="text-end">
                                <div class="h3 fw-bold mb-0" style="color: #141E33;">{{ number_format($summary['pending_inquiries']) }}</div>
                                <div class="small fw-semibold text-muted" style="font-size: 0.74rem;">
                                    Avg {{ $summary['avg_guests'] }} guests
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Table Card: Popular Event Types / Services --}}
        <div class="col-xl-6">
            <div class="bg-white rounded-4 p-4 border shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0" style="color: #141E33;">Top Requested Event Types</h2>
                    <span class="small text-muted">{{ $summary['total_inquiries'] }} total bookings</span>
                </div>

                @php $maxTotal = max(1, $summary['total_inquiries']); @endphp
                @if (empty($eventTypes))
                    <p class="text-muted small mb-0 py-4 text-center">No inquiry data recorded in this period yet.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle small mb-0">
                            <thead class="text-muted">
                                <tr>
                                    <th>#</th>
                                    <th>Event Type</th>
                                    <th style="width: 38%;">Popularity</th>
                                    <th class="text-end">Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventTypes as $type => $count)
                                    @php $pct = round(($count / $maxTotal) * 100); @endphp
                                    <tr>
                                        <td class="text-muted">{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $type }}</td>
                                        <td>
                                            <div class="progress rounded-pill" style="height: 6px; background-color: #EEF1F6;">
                                                <div class="progress-bar rounded-pill" style="width: {{ $pct }}%; background-color: #141E33;"></div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge rounded-pill" style="background-color: #EEF4FD; color: #2B59C3;">{{ $pct }}%</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Middle Row: Dual-Line Inquiries Chart (6) + Contact Channels Donut (3) + Monthly Growth Bars (3) --}}
    <div class="row g-4 mb-4">
        {{-- Dual-Line Inquiries Analytics --}}
        <div class="col-xl-6">
            <div class="bg-white rounded-4 p-4 border shadow-sm h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h6 fw-bold mb-0" style="color: #141E33;">Inquiries Analytics</h2>
                    <div class="d-flex align-items-center gap-3 small">
                        <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #141E33;"></span>Total</span>
                        <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #D4A843;"></span>Confirmed</span>
                    </div>
                </div>

                @php
                    $countPoints = count($chartPoints);
                    $maxVal = max(1, collect($chartPoints)->max('count'));
                    $svgW = 540;
                    $svgH = 200;
                    $padL = 32;
                    $padR = 14;
                    $padT = 16;
                    $padB = 28;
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

                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-100" style="height: 210px;" role="img" aria-label="Inquiries Analytics">
                    @for ($g = 0; $g <= 4; $g++)
                        @php
                            $gy = $padT + ($g / 4) * $plotH;
                            $gVal = round($maxVal * (1 - $g / 4));
                        @endphp
                        <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="#F0ECE4"/>
                        <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="10" fill="#646D7E">{{ $gVal }}</text>
                    @endfor

                    <polyline fill="none" stroke="#141E33" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round" points="{{ $lineTotal }}"/>
                    <polyline fill="none" stroke="#D4A843" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round" points="{{ $lineConf }}"/>

                    @php $step = max(1, (int) ceil($countPoints / 6)); @endphp
                    @foreach ($totalCoords as $idx => $c)
                        <circle cx="{{ $c['x'] }}" cy="{{ $c['y'] }}" r="3" fill="#141E33">
                            <title>{{ $c['label'] }}: {{ $c['count'] }} total</title>
                        </circle>
                        @if ($idx % $step === 0 || $idx === $countPoints - 1)
                            <text x="{{ $c['x'] }}" y="{{ $svgH - 6 }}" text-anchor="middle" font-size="10" fill="#646D7E">{{ $c['label'] }}</text>
                        @endif
                    @endforeach
                </svg>
            </div>
        </div>

        {{-- Center Donut Card: Contact Channels / Pipeline --}}
        <div class="col-md-6 col-xl-3">
            <div class="bg-white rounded-4 p-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                <h2 class="h6 fw-bold mb-2" style="color: #141E33;">Contact Channels</h2>

                @php
                    $wa = $contactMethods['WhatsApp'] ?? 0;
                    $ph = $contactMethods['Phone Call'] ?? 0;
                    $em = $contactMethods['Email'] ?? 0;
                    $chSum = max(1, $wa + $ph + $em);
                    $circ = 2 * pi() * 44; // ~276.46
                    $waLen = ($wa / $chSum) * $circ;
                    $phLen = ($ph / $chSum) * $circ;
                    $emLen = ($em / $chSum) * $circ;
                @endphp

                <div class="d-flex justify-content-center my-2">
                    <svg width="140" height="140" viewBox="0 0 120 120" role="img" aria-label="Preferred Contact Channels">
                        <circle cx="60" cy="60" r="44" fill="none" stroke="#F1EFEA" stroke-width="16"/>
                        @if ($wa + $ph + $em > 0)
                            <circle cx="60" cy="60" r="44" fill="none" stroke="#141E33" stroke-width="16"
                                    stroke-dasharray="{{ $waLen }} {{ $circ }}" transform="rotate(-90 60 60)"/>
                            <circle cx="60" cy="60" r="44" fill="none" stroke="#D4A843" stroke-width="16"
                                    stroke-dasharray="{{ $phLen }} {{ $circ }}" stroke-dashoffset="-{{ $waLen }}" transform="rotate(-90 60 60)"/>
                            <circle cx="60" cy="60" r="44" fill="none" stroke="#E87A70" stroke-width="16"
                                    stroke-dasharray="{{ $emLen }} {{ $circ }}" stroke-dashoffset="-{{ $waLen + $phLen }}" transform="rotate(-90 60 60)"/>
                        @endif
                        <text x="60" y="57" text-anchor="middle" font-size="14" font-weight="700" fill="#141E33">
                            {{ $summary['quoted_pipeline'] > 0 ? 'PKR ' . number_format($summary['quoted_pipeline'] / 1000) . 'k' : $summary['total_inquiries'] }}
                        </text>
                        <text x="60" y="71" text-anchor="middle" font-size="8" fill="#646D7E">
                            {{ $summary['quoted_pipeline'] > 0 ? 'Quoted' : 'Total Events' }}
                        </text>
                    </svg>
                </div>

                <div class="d-flex justify-content-center gap-3 small">
                    <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #141E33;"></span>WA ({{ $wa }})</span>
                    <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #D4A843;"></span>Call ({{ $ph }})</span>
                    <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #E87A70;"></span>Email ({{ $em }})</span>
                </div>
            </div>
        </div>

        {{-- Right Bar Card: Monthly Growth --}}
        <div class="col-md-6 col-xl-3">
            <div class="bg-white rounded-4 p-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                <h2 class="h6 fw-bold mb-3" style="color: #141E33;">Monthly Growth</h2>

                @php $maxBar = max(1, collect($monthlyBars)->max('count')); @endphp
                <div class="d-flex align-items-end justify-content-between gap-2 pt-3" style="height: 155px;">
                    @foreach ($monthlyBars as $idx => $bar)
                        @php
                            $hPct = max(14, round(($bar['count'] / $maxBar) * 100));
                            $isLatest = $loop->last;
                        @endphp
                        <div class="d-flex flex-column align-items-center flex-grow-1 h-100 justify-content-end">
                            @if ($isLatest)
                                <span class="badge mb-1" style="background-color: #9AE64C; color: #141E33; font-size: 0.65rem;">
                                    {{ $bar['count'] }}
                                </span>
                            @endif
                            <div class="w-100 rounded-top-3"
                                 title="{{ $bar['label'] }}: {{ $bar['count'] }}"
                                 style="height: {{ $hPct }}%; max-width: 26px; background-color: {{ $isLatest ? '#141E33' : '#EAE6F3' }};">
                            </div>
                            <span class="text-muted mt-2" style="font-size: 0.7rem;">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Recent Inquiries List (Orders List Style) --}}
    <div class="bg-white rounded-4 p-4 border shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0" style="color: #141E33;">Recent Inquiries List</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="eb-text-link small">View All Inquiries <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        @if ($recentInquiries->isEmpty())
            <p class="text-muted small mb-0 py-3">No inquiries submitted in this period yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="text-muted">
                        <tr>
                            <th>#</th>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer Name</th>
                            <th>Location</th>
                            <th>Quoted Amount</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentInquiries as $inq)
                            @php
                                $dotColor = match ($inq->status) {
                                    'confirmed' => '#22C55E',
                                    'quoted' => '#3B82F6',
                                    'contacted' => '#D4A843',
                                    default => '#F59E0B',
                                };
                            @endphp
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">#{{ $inq->id }}</td>
                                <td class="text-muted">{{ $inq->created_at->format('M d, Y') }}</td>
                                <td class="fw-medium">{{ $inq->name }}</td>
                                <td>{{ $inq->event_location ?? '—' }}</td>
                                <td>{{ $inq->quoted_amount ?? 'Pending Quote' }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 fw-medium text-capitalize">
                                        <span class="rounded-circle d-inline-block" style="width: 7px; height: 7px; background-color: {{ $dotColor }};"></span>
                                        {{ $inq->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.inquiries.index', ['status' => $inq->status]) }}" class="text-dark text-decoration-none">
                                        <i class="bi bi-three-dots"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
