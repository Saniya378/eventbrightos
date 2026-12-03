<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_published' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request, isNew: true);
        $imagePath = 'storage/' . $request->file('image_file')->store('services', 'public');
        $gallery = [$imagePath];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $gallery[] = 'storage/' . $file->store('services/gallery', 'public');
            }
        }

        Service::create([
            'slug' => $this->uniqueSlug($validated['title']),
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'lead' => $validated['lead'] ?? $validated['description'],
            'overview' => $validated['overview'] ?? $validated['description'],
            'image' => $imagePath,
            'gallery' => array_values(array_unique($gallery)),
            'deliverables' => $this->parseLines($validated['deliverables_text'] ?? ''),
            'ideal_for' => $this->parseLines($validated['ideal_for_text'] ?? ''),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.services.index')->with('admin_success', 'Service added successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request, isNew: false);

        $imagePath = $service->image;
        if ($request->hasFile('image_file')) {
            if (str_starts_with($service->image, 'storage/')) {
                Storage::disk('public')->delete(substr($service->image, 8));
            }
            $imagePath = 'storage/' . $request->file('image_file')->store('services', 'public');
        }

        $removePaths = (array) $request->input('remove_gallery', []);
        $gallery = array_values(array_filter(
            $service->gallery ?? [$imagePath],
            static fn (string $path): bool => !in_array($path, $removePaths, true)
        ));
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $gallery[] = 'storage/' . $file->store('services/gallery', 'public');
            }
        }

        $service->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'lead' => $validated['lead'] ?? $validated['description'],
            'overview' => $validated['overview'] ?? $validated['description'],
            'image' => $imagePath,
            'gallery' => array_values(array_unique($gallery)),
            'deliverables' => $this->parseLines($validated['deliverables_text'] ?? ''),
            'ideal_for' => $this->parseLines($validated['ideal_for_text'] ?? ''),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.services.index')->with('admin_success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if (str_starts_with($service->image, 'storage/')) {
            Storage::disk('public')->delete(substr($service->image, 8));
        }
        $service->delete();

        return back()->with('admin_success', 'Service deleted.');
    }

    private function validateService(Request $request, bool $isNew): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'lead' => ['nullable', 'string', 'max:1000'],
            'overview' => ['nullable', 'string', 'max:2000'],
            'deliverables_text' => ['nullable', 'string', 'max:2000'],
            'ideal_for_text' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => [$isNew ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function parseLines(string $raw): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'service';
        $slug = $base;
        $counter = 2;

        while (Service::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
