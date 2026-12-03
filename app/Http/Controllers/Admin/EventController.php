<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('admin.events.index', [
            'events' => Event::orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event(['is_published' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request, isNew: true);

        $imagePath = $request->file('image_file')->store('events', 'public');
        $slug = $this->uniqueSlug($validated['title']);
        $gallery = ['storage/' . $imagePath];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $gallery[] = 'storage/' . $file->store('events/gallery', 'public');
            }
        }

        Event::create([
            'slug' => $slug,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => 'storage/' . $imagePath,
            'gallery' => array_values(array_unique($gallery)),
            'format' => $validated['format'] ?? null,
            'focus' => $validated['focus'] ?? null,
            'summary' => $validated['summary'],
            'highlights' => $this->parseHighlights($validated['highlights_text'] ?? ''),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.events.index')->with('admin_success', 'Event created successfully.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $this->validateEvent($request, isNew: false);

        $imagePath = $event->image;
        if ($request->hasFile('image_file')) {
            if (str_starts_with($event->image, 'storage/')) {
                Storage::disk('public')->delete(substr($event->image, 8));
            }
            $imagePath = 'storage/' . $request->file('image_file')->store('events', 'public');
        }

        $removePaths = (array) $request->input('remove_gallery', []);
        $gallery = array_values(array_filter(
            $event->gallery ?? [$imagePath],
            static fn (string $path): bool => !in_array($path, $removePaths, true)
        ));
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $gallery[] = 'storage/' . $file->store('events/gallery', 'public');
            }
        }

        $event->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'image' => $imagePath,
            'gallery' => array_values(array_unique($gallery)),
            'format' => $validated['format'] ?? null,
            'focus' => $validated['focus'] ?? null,
            'summary' => $validated['summary'],
            'highlights' => $this->parseHighlights($validated['highlights_text'] ?? ''),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.events.index')->with('admin_success', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if (str_starts_with($event->image, 'storage/')) {
            Storage::disk('public')->delete(substr($event->image, 8));
        }
        $event->delete();

        return back()->with('admin_success', 'Event deleted.');
    }

    private function validateEvent(Request $request, bool $isNew): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:220'],
            'format' => ['nullable', 'string', 'max:160'],
            'focus' => ['nullable', 'string', 'max:200'],
            'summary' => ['required', 'string', 'max:2000'],
            'highlights_text' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => [$isNew ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function parseHighlights(string $raw): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $counter = 2;

        while (Event::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
