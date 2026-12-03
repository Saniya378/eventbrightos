@extends('layouts.admin')

@section('title', ($event->exists ? 'Edit Event' : 'Add Event') . ' — Admin')
@section('page_title', $event->exists ? 'Edit Event' : 'Add New Event')

@section('content')
    <div class="eb-stat-card" style="max-width: 780px;">
        <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="title" class="form-label eb-form-label">Event Title *</label>
                    <input type="text" class="form-control eb-form-control" id="title" name="title" value="{{ old('title', $event->title) }}" required>
                </div>
                <div class="col-md-5">
                    <label for="category" class="form-label eb-form-label">Category *</label>
                    <input type="text" class="form-control eb-form-control" id="category" name="category" value="{{ old('category', $event->category) }}" placeholder="e.g. Weddings, Corporate" required>
                </div>
                <div class="col-md-8">
                    <label for="subtitle" class="form-label eb-form-label">Subtitle</label>
                    <input type="text" class="form-control eb-form-control" id="subtitle" name="subtitle" value="{{ old('subtitle', $event->subtitle) }}">
                </div>
                <div class="col-md-4">
                    <label for="sort_order" class="form-label eb-form-label">Sort Order</label>
                    <input type="number" class="form-control eb-form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $event->sort_order ?? 0) }}" min="0">
                </div>
                <div class="col-md-6">
                    <label for="format" class="form-label eb-form-label">Event Format</label>
                    <input type="text" class="form-control eb-form-control" id="format" name="format" value="{{ old('format', $event->format) }}">
                </div>
                <div class="col-md-6">
                    <label for="focus" class="form-label eb-form-label">Production Focus</label>
                    <input type="text" class="form-control eb-form-control" id="focus" name="focus" value="{{ old('focus', $event->focus) }}">
                </div>
                <div class="col-12">
                    <label for="summary" class="form-label eb-form-label">Summary *</label>
                    <textarea class="form-control eb-form-control" id="summary" name="summary" rows="3" required>{{ old('summary', $event->summary) }}</textarea>
                </div>
                <div class="col-12">
                    <label for="highlights_text" class="form-label eb-form-label">Highlights (one per line)</label>
                    <textarea class="form-control eb-form-control" id="highlights_text" name="highlights_text" rows="3">{{ old('highlights_text', is_array($event->highlights) ? implode("\n", $event->highlights) : '') }}</textarea>
                </div>
                <div class="col-12">
                    <label for="image_file" class="form-label eb-form-label">Cover Image {{ $event->exists ? '(Optional)' : '*' }}</label>
                    <input type="file" class="form-control eb-form-control" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp" {{ $event->exists ? '' : 'required' }}>
                    @if ($event->exists && $event->image)
                        <div class="mt-2">
                            <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="rounded" style="height: 80px; object-fit: cover;">
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label for="gallery_files" class="form-label eb-form-label">Additional Event Photos (Multiple allowed)</label>
                    <input type="file" class="form-control eb-form-control" id="gallery_files" name="gallery_files[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                    @if ($event->exists && !empty($event->gallery))
                        <div class="row g-2 mt-2">
                            @foreach ($event->gallery as $gImg)
                                <div class="col-4 col-sm-3">
                                    <div class="border rounded p-1 text-center">
                                        <img src="{{ asset($gImg) }}" alt="Event Gallery" class="rounded w-100 mb-1" style="height: 60px; object-fit: cover;">
                                        <label class="small text-danger d-inline-flex align-items-center gap-1" style="font-size: 0.7rem;">
                                            <input type="checkbox" name="remove_gallery[]" value="{{ $gImg }}"> Remove
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_published">Publish on public website</label>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn eb-btn-gold">{{ $event->exists ? 'Save Changes' : 'Create Event' }}</button>
                    <a href="{{ route('admin.events.index') }}" class="btn eb-btn-outline-dark">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection
