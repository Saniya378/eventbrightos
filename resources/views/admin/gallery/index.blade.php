@extends('layouts.admin')

@section('title', 'Photo Gallery — Admin')
@section('page_title', 'Photo Gallery')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="eb-stat-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Upload Photo</h2>
                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="label" class="form-label eb-form-label">Photo Title / Caption *</label>
                        <input type="text" class="form-control eb-form-control" id="label" name="label" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label eb-form-label">Category *</label>
                        <select class="form-select eb-form-control" id="category" name="category" required>
                            @foreach ($categories as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="source_url" class="form-label eb-form-label">Source URL (Optional)</label>
                        <input type="url" class="form-control eb-form-control" id="source_url" name="source_url" placeholder="https://...">
                    </div>
                    <div class="mb-3">
                        <label for="image_file" class="form-label eb-form-label">Image File *</label>
                        <input type="file" class="form-control eb-form-control" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp" required>
                    </div>
                    <button type="submit" class="btn eb-btn-gold w-100">Upload Photo</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="eb-stat-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Gallery Photos ({{ $items->count() }})</h2>
                <div class="row g-3">
                    @foreach ($items as $item)
                        <div class="col-sm-6 col-md-4">
                            <div class="border rounded p-2 h-100 d-flex flex-column">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->label }}" class="rounded mb-2" style="height: 150px; width: 100%; object-fit: cover;">
                                <div class="small fw-semibold mb-1">{{ $item->label }}</div>
                                <div class="small text-muted mb-2">{{ $item->tag }}</div>
                                <div class="mt-auto d-flex justify-content-between align-items-center gap-1">
                                    <form action="{{ route('admin.gallery.toggle', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $item->is_published ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                            {{ $item->is_published ? 'Visible' : 'Hidden' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this photo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
