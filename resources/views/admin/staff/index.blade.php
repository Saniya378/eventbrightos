@extends('layouts.admin')

@section('title', 'Staff Accounts — Admin')
@section('page_title', 'Staff Accounts &amp; Permissions')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="eb-stat-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Create Staff Account</h2>
                <form action="{{ route('admin.staff.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label eb-form-label">Full Name *</label>
                        <input type="text" class="form-control eb-form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label eb-form-label">Email Address *</label>
                        <input type="email" class="form-control eb-form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label eb-form-label">Password (min 8 chars) *</label>
                        <input type="password" class="form-control eb-form-control" id="password" name="password" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label eb-form-label">Access Role *</label>
                        <select class="form-select eb-form-control" id="role" name="role" required>
                            <option value="staff">Staff (Inquiries, Events, Gallery, Videos, Reviews)</option>
                            <option value="admin">Admin (Full Access + Staff Management)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn eb-btn-gold w-100">Create Account</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="eb-stat-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Authorized Team ({{ $staffUsers->count() }})</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($staffUsers as $member)
                                <tr>
                                    <td class="fw-semibold">{{ $member->name }}</td>
                                    <td>{{ $member->email }}</td>
                                    <td>
                                        <form action="{{ route('admin.staff.role', $member) }}" method="POST" class="d-inline-flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()" {{ $member->id === auth()->id() ? 'disabled' : '' }}>
                                                <option value="admin" {{ $member->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                <option value="staff" {{ $member->role === 'staff' ? 'selected' : '' }}>Staff</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        @if ($member->id !== auth()->id())
                                            <form action="{{ route('admin.staff.destroy', $member) }}" method="POST" onsubmit="return confirm('Remove this staff account?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @else
                                            <span class="text-muted">You</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
