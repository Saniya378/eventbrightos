@extends('layouts.admin')

@section('title', ($service->exists ? 'Edit Service' : 'Add Service') . ' — Admin')
@section('page_title', $service->exists ? 'Edit Service' : 'Add New Service')

@section('content')
    <div class="eb-stat-card" style="max-width: 780px;">
        <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($service->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="title" class="form-label eb-form-label">Service Title *</label>
                    <input type="text" class="form-control eb-form-control" id="title" name="title" value="{{ old('title', $service->title) }}" required>
                </div>
                <div class="col-md-5">
                    <label for="category" class="form-label eb-form-label">Category *</label>
                    <input type="text" class="form-control eb-form-control" id="category" name="category" value="{{ old('category', $service->category) }}" required>
                </div>
                <div class="col-12">
                    <label for="description" class="form-label eb-form-label">Short Description *</label>
                    <textarea class="form-control eb-form-control" id="description" name="description" rows="2" required>{{ old('description', $service->description) }}</textarea>
                </div>
                <div class="col-12">
                    <label for="lead" class="form-label eb-form-label">Lead Summary</label>
                    <textarea class="form-control eb-form-control" id="lead" name="lead" rows="2">{{ old('lead', $service->lead) }}</textarea>
                </div>
                <div class="col-12">
                    <label for="overview" class="form-label eb-form-label">Detailed Overview</label>
                    <textarea class="form-control eb-form-control" id="overview" name="overview" rows="3">{{ old('overview', $service->overview) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="deliverables_text" class="form-label eb-form-label">Deliverables (one per line)</label>
                    <textarea class="form-control eb-form-control" id="deliverables_text" name="deliverables_text" rows="4">{{ old('deliverables_text', is_array($service->deliverables) ? implode("\n", $service->deliverables) : '') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="ideal_for_text" class="form-label eb-form-label">Ideal Occasions (one per line)</label>
                    <textarea class="form-control eb-form-control" id="ideal_for_text" name="ideal_for_text" rows="4">{{ old('ideal_for_text', is_array($service->ideal_for) ? implode("\n", $service->ideal_for) : '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label for="sort_order" class="form-label eb-form-label">Sort Order</label>
                    <input type="number" class="form-control eb-form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0">
                </div>
                <div class="col-md-8">
                    <label for="image_file" class="form-label eb-form-label">Service Image {{ $service->exists ? '(Optional)' : '*' }}</label>
                    <input type="file" class="form-control eb-form-control" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp" {{ $service->exists ? '' : 'required' }}>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $service->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_published">Publish on public website</label>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn eb-btn-gold">{{ $service->exists ? 'Save Changes' : 'Create Service' }}</button>
                    <a href="{{ route('admin.services.index') }}" class="btn eb-btn-outline-dark">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection
