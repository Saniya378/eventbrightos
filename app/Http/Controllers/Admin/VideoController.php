<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        return view('admin.videos.index', [
            'videos' => Video::orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'youtube_url' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:160'],
            'source_caption' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
        ]);

        $youtubeId = Video::extractYoutubeId($validated['youtube_url']);
        if (!$youtubeId) {
            return back()->withInput()->withErrors(['youtube_url' => 'Please enter a valid YouTube video/Shorts URL or 11-character ID.']);
        }

        if (Video::where('youtube_id', $youtubeId)->exists()) {
            return back()->withInput()->withErrors(['youtube_url' => 'This YouTube video is already in the gallery.']);
        }

        Video::create([
            'youtube_id' => $youtubeId,
            'title' => $validated['title'],
            'source_caption' => $validated['source_caption'] ?? 'Official Eventbrightos Short',
            'category' => $validated['category'],
            'is_published' => true,
            'sort_order' => (int) (Video::max('sort_order') + 1),
        ]);

        return back()->with('admin_success', 'YouTube video added to gallery.');
    }

    public function toggle(Video $video): RedirectResponse
    {
        $video->update(['is_published' => !$video->is_published]);

        return back()->with('admin_success', 'Video visibility updated.');
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $validated = $request->validate([
            'youtube_url' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:160'],
            'source_caption' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
        ]);

        $youtubeId = Video::extractYoutubeId($validated['youtube_url']);
        if (!$youtubeId) {
            return back()->withInput()->withErrors(['youtube_url' => 'Please enter a valid YouTube video/Shorts URL or 11-character ID.']);
        }

        if (Video::where('youtube_id', $youtubeId)->where('id', '!=', $video->id)->exists()) {
            return back()->withInput()->withErrors(['youtube_url' => 'Another video already uses this YouTube ID.']);
        }

        $video->update([
            'youtube_id' => $youtubeId,
            'title' => $validated['title'],
            'source_caption' => $validated['source_caption'] ?? 'Official Eventbrightos Short',
            'category' => $validated['category'],
        ]);

        return back()->with('admin_success', 'Video updated successfully.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        $video->delete();

        return back()->with('admin_success', 'Video removed.');
    }
}
