@extends('layouts.admin')

@section('title', 'Video Gallery — Admin')
@section('page_title', 'YouTube Video Gallery')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="eb-stat-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Add YouTube Video / Short</h2>
                <form action="{{ route('admin.videos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="youtube_url" class="form-label eb-form-label">YouTube URL or ID *</label>
                        <input type="text" class="form-control eb-form-control" id="youtube_url" name="youtube_url" placeholder="https://www.youtube.com/shorts/..." required>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label eb-form-label">Display Title *</label>
                        <input type="text" class="form-control eb-form-control" id="title" name="title" placeholder="e.g. Event Highlight 5" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label eb-form-label">Category *</label>
                        <input type="text" class="form-control eb-form-control" id="category" name="category" value="Event Highlights" required>
                    </div>
                    <div class="mb-3">
                        <label for="source_caption" class="form-label eb-form-label">Short Caption</label>
                        <input type="text" class="form-control eb-form-control" id="source_caption" name="source_caption" placeholder="e.g. Wedding Stage Decoration">
                    </div>
                    <button type="submit" class="btn eb-btn-gold w-100">Add Video</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="eb-stat-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Published &amp; Saved Videos ({{ $videos->count() }})</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>YouTube ID</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($videos as $video)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $video->title }}</div>
                                        <div class="text-muted">{{ $video->source_caption }}</div>
                                    </td>
                                    <td>
                                        <a href="https://www.youtube.com/shorts/{{ $video->youtube_id }}" target="_blank" rel="noopener noreferrer">
                                            {{ $video->youtube_id }}
                                        </a>
                                    </td>
                                    <td>{{ $video->category }}</td>
                                    <td>
                                        <form action="{{ route('admin.videos.toggle', $video) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $video->is_published ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                                {{ $video->is_published ? 'Published' : 'Hidden' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" onsubmit="return confirm('Remove this video?');">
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
            </div>
        </div>
    </div>
@endsection
