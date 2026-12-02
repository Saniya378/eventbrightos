<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    private const CATEGORY_TAGS = [
        'weddings' => 'Weddings',
        'decoration' => 'Stage & Decoration',
        'highlights' => 'Event Highlights',
    ];

    public function index(): View
    {
        return view('admin.gallery.index', [
            'items' => GalleryItem::orderBy('sort_order')->latest()->get(),
            'categories' => self::CATEGORY_TAGS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:weddings,decoration,highlights'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $request->file('image_file')->store('gallery', 'public');

        GalleryItem::create([
            'label' => $validated['label'],
            'category' => $validated['category'],
            'tag' => self::CATEGORY_TAGS[$validated['category']],
            'image' => 'storage/' . $path,
            'source_url' => $validated['source_url'] ?? null,
            'is_published' => true,
            'sort_order' => (int) (GalleryItem::max('sort_order') + 1),
        ]);

        return back()->with('admin_success', 'Photo added to gallery.');
    }

    public function toggle(GalleryItem $galleryItem): RedirectResponse
    {
        $galleryItem->update(['is_published' => !$galleryItem->is_published]);

        return back()->with('admin_success', 'Gallery photo visibility updated.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        if (str_starts_with($galleryItem->image, 'storage/')) {
            Storage::disk('public')->delete(substr($galleryItem->image, 8));
        }
        $galleryItem->delete();

        return back()->with('admin_success', 'Gallery photo deleted.');
    }
}
