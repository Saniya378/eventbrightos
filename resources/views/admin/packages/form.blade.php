@extends('layouts.admin')

@section('title', ($package->exists ? 'Edit Package' : 'Add Package') . ' — Admin')
@section('page_title', $package->exists ? 'Edit Package' : 'Add New Package')

@section('content')
    <div class="eb-stat-card" style="max-width: 720px;">
        <form action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" method="POST">
            @csrf
            @if ($package->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="name" class="form-label eb-form-label">Package Name *</label>
                    <input type="text" class="form-control eb-form-control" id="name" name="name" value="{{ old('name', $package->name) }}" required>
                </div>
                <div class="col-md-5">
                    <label for="pricing_label" class="form-label eb-form-label">Price / Quote Label *</label>
                    <input type="text" class="form-control eb-form-control" id="pricing_label" name="pricing_label" value="{{ old('pricing_label', $package->pricing_label) }}" placeholder="e.g. Custom Quote or PKR 150,000" required>
                </div>
                <div class="col-md-8">
                    <label for="eyebrow" class="form-label eb-form-label">Subtitle / Eyebrow *</label>
                    <input type="text" class="form-control eb-form-control" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $package->eyebrow) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="sort_order" class="form-label eb-form-label">Sort Order</label>
                    <input type="number" class="form-control eb-form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $package->sort_order ?? 0) }}" min="0">
                </div>
                <div class="col-12">
                    <label for="summary" class="form-label eb-form-label">Summary *</label>
                    <textarea class="form-control eb-form-control" id="summary" name="summary" rows="3" required>{{ old('summary', $package->summary) }}</textarea>
                </div>
                <div class="col-12">
                    <label for="inclusions_text" class="form-label eb-form-label">Inclusions (one per line)</label>
                    <textarea class="form-control eb-form-control" id="inclusions_text" name="inclusions_text" rows="5">{{ old('inclusions_text', is_array($package->inclusions) ? implode("\n", $package->inclusions) : '') }}</textarea>
                </div>
                <div class="col-12 d-flex gap-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_featured">Highlight as Featured Tier</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $package->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_published">Publish on public website</label>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn eb-btn-gold">{{ $package->exists ? 'Save Changes' : 'Create Package' }}</button>
                    <a href="{{ route('admin.packages.index') }}" class="btn eb-btn-outline-dark">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection
