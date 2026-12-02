@extends('layouts.admin')

@section('title', 'Inquiries — Admin')
@section('page_title', 'Quotation &amp; Inquiry Workflow')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.inquiries.index') }}" class="btn eb-filter-btn {{ !$activeStatus ? 'active' : '' }}">All</a>
            @foreach ($statuses as $st)
                <a href="{{ route('admin.inquiries.index', ['status' => $st]) }}" class="btn eb-filter-btn {{ $activeStatus === $st ? 'active' : '' }}">
                    {{ ucfirst($st) }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('admin.inquiries.export', $activeStatus ? ['status' => $activeStatus] : []) }}" class="btn btn-sm eb-btn-outline-dark">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
    </div>

    <div class="eb-stat-card">
        @if ($inquiries->isEmpty())
            <p class="text-muted small mb-0">No inquiries found.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-3">
                    <thead>
                        <tr>
                            <th>Client &amp; Contact</th>
                            <th>Event &amp; Location</th>
                            <th>Message</th>
                            <th style="min-width: 220px;">Workflow &amp; Assignment</th>
                            <th>Customer Confirmation</th>
                            <th class="text-end">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inquiries as $inquiry)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $inquiry->name }}</div>
                                    <div>{{ $inquiry->phone }}</div>
                                    @if ($inquiry->email)
                                        <div class="text-muted">{{ $inquiry->email }}</div>
                                    @endif
                                    @if ($inquiry->preferred_contact_method)
                                        <div class="badge bg-light text-dark border mt-1">Prefers: {{ $inquiry->preferred_contact_method }}</div>
                                    @endif
                                    <div class="text-muted mt-1">{{ $inquiry->created_at->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $inquiry->event_type }}</div>
                                    <div class="text-muted">
                                        <i class="bi bi-geo-alt eb-text-gold"></i> {{ $inquiry->event_location ?? 'Location TBD' }}
                                    </div>
                                    <div class="text-muted">
                                        {{ $inquiry->event_date ?? 'Date TBD' }}
                                        @if ($inquiry->event_time)
                                            &middot; {{ $inquiry->event_time }}
                                        @endif
                                    </div>
                                    @if ($inquiry->expected_guests)
                                        <div class="text-muted">Guests: {{ $inquiry->expected_guests }}</div>
                                    @endif
                                    @if ($inquiry->estimated_budget)
                                        <div class="text-muted">Budget: {{ $inquiry->estimated_budget }}</div>
                                    @endif
                                    @if (!empty($inquiry->services_required))
                                        <div class="mt-1 d-flex flex-wrap gap-1">
                                            @foreach ($inquiry->services_required as $srv)
                                                <span class="badge bg-light text-dark border" style="font-size: 0.68rem;">{{ $srv }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td style="max-width: 210px;">
                                    <div>{{ \Illuminate\Support\Str::limit($inquiry->message, 100) }}</div>
                                    @if ($inquiry->reference_photo_path)
                                        <a href="{{ asset($inquiry->reference_photo_path) }}" target="_blank" class="d-inline-block mt-2 small text-decoration-none">
                                            <i class="bi bi-image me-1"></i>View Reference Photo
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.inquiries.status', $inquiry) }}" method="POST" class="d-flex flex-column gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach ($statuses as $st)
                                                <option value="{{ $st }}" {{ $inquiry->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="assigned_to" class="form-control form-control-sm" value="{{ $inquiry->assigned_to }}" placeholder="Assign staff name...">
                                        <input type="text" name="quoted_amount" class="form-control form-control-sm" value="{{ $inquiry->quoted_amount }}" placeholder="Quoted amount...">
                                        <button type="submit" class="btn btn-sm eb-btn-outline-dark">Save Workflow</button>
                                    </form>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        @if ($inquiry->email)
                                            <form action="{{ route('admin.inquiries.confirm-email', $inquiry) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-dark" title="Send confirmation email">
                                                    <i class="bi bi-envelope-check me-1"></i>Email
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ $inquiry->whatsappConfirmationUrl() }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-success"
                                           title="Open pre-filled WhatsApp confirmation">
                                            <i class="bi bi-whatsapp me-1"></i>WhatsApp
                                        </a>
                                        <form action="{{ route('admin.inquiries.confirm-whatsapp', $inquiry) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Mark WhatsApp confirmation sent">
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        </form>
                                    </div>
                                    @if ($inquiry->confirmed_at)
                                        <div class="text-success" style="font-size: 0.72rem;">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Confirmed via {{ ucfirst($inquiry->confirmation_channel) }} ({{ $inquiry->confirmed_at->diffForHumans() }})
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $inquiries->links() }}
        @endif
    </div>
@endsection
