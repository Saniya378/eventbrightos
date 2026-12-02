@extends('layouts.admin')

@section('title', 'Admin Dashboard — Eventbrightos')
@section('page_title', 'Dashboard & Analytics')

@section('content')
    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl">
            <div class="eb-stat-card">
                <p class="eb-eyebrow mb-1">PENDING INQUIRIES</p>
                <div class="eb-stat-value">{{ $stats['pending_inquiries'] }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="eb-stat-card">
                <p class="eb-eyebrow mb-1">TOTAL INQUIRIES</p>
                <div class="eb-stat-value">{{ $stats['total_inquiries'] }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="eb-stat-card">
                <p class="eb-eyebrow mb-1">CONFIRMED ({{ $stats['conversion_rate'] }}%)</p>
                <div class="eb-stat-value">{{ $stats['confirmed_inquiries'] }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="eb-stat-card">
                <p class="eb-eyebrow mb-1">PUBLISHED EVENTS</p>
                <div class="eb-stat-value">{{ $stats['published_events'] }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="eb-stat-card">
                <p class="eb-eyebrow mb-1">GALLERY / VIDEOS</p>
                <div class="eb-stat-value">{{ $stats['gallery_items'] }} <span class="fs-6 text-muted">/ {{ $stats['videos'] }}</span></div>
            </div>
        </div>
    </div>

    {{-- Analytics Row --}}
    <div class="row g-4 mb-4">
        {{-- Inquiries by Status --}}
        <div class="col-lg-4">
            <div class="eb-stat-card h-100">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Inquiries by Status</h2>
                @php $maxTotal = max(1, $stats['total_inquiries']); @endphp
                @foreach (['pending' => 'Pending', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'confirmed' => 'Confirmed'] as $key => $label)
                    @php
                        $count = $statusBreakdown[$key] ?? 0;
                        $pct = round(($count / $maxTotal) * 100);
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ $label }}</span>
                            <span class="fw-semibold">{{ $count }} ({{ $pct }}%)</span>
                        </div>
                        <div class="progress" style="height: 8px; background-color: var(--eb-cream);">
                            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; background-color: {{ $key === 'confirmed' ? 'var(--eb-gold)' : 'var(--eb-navy)' }};" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Top Event Types --}}
        <div class="col-lg-4">
            <div class="eb-stat-card h-100">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Popular Event Types</h2>
                @forelse ($topEventTypes as $row)
                    @php $pct = round(($row->total / $maxTotal) * 100); @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-truncate me-2">{{ $row->event_type }}</span>
                            <span class="fw-semibold">{{ $row->total }}</span>
                        </div>
                        <div class="progress" style="height: 8px; background-color: var(--eb-cream);">
                            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; background-color: var(--eb-gold);"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No inquiry data yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Top Customer Locations & Monthly Trend --}}
        <div class="col-lg-4">
            <div class="eb-stat-card h-100">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Top Event Locations</h2>
                @forelse ($topLocations as $loc)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom eb-border-subtle small">
                        <span><i class="bi bi-geo-alt eb-text-gold me-1"></i>{{ $loc->event_location }}</span>
                        <span class="badge bg-light text-dark border">{{ $loc->total }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-3">No location data yet.</p>
                @endforelse

                @if ($monthlyInquiries->isNotEmpty())
                    <h3 class="h6 fw-bold mt-4 mb-2" style="color: var(--eb-navy);">Monthly Inquiries</h3>
                    @foreach ($monthlyInquiries as $month => $count)
                        <div class="d-flex justify-content-between small py-1">
                            <span class="text-muted">{{ $month }}</span>
                            <span class="fw-semibold">{{ $count }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Inquiries --}}
    <div class="eb-stat-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 mb-0 fw-bold" style="color: var(--eb-navy);">Recent Inquiries</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="eb-text-link">Manage &amp; Confirm <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        @if ($recentInquiries->isEmpty())
            <p class="text-muted small mb-0">No inquiries submitted yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Phone</th>
                            <th>Event Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Confirmation</th>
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
                                <td><span class="badge bg-secondary text-uppercase">{{ $inquiry->status }}</span></td>
                                <td>
                                    @if ($inquiry->confirmation_channel)
                                        <span class="badge bg-success text-uppercase">{{ $inquiry->confirmation_channel }}</span>
                                    @else
                                        <span class="text-muted">Pending</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $inquiry->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
