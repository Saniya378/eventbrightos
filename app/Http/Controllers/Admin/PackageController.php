<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('admin.packages.index', [
            'packages' => Package::orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.packages.form', [
            'package' => new Package(['is_published' => true, 'pricing_label' => 'Custom Quote']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        Package::create([
            'name' => $validated['name'],
            'eyebrow' => $validated['eyebrow'],
            'pricing_label' => $validated['pricing_label'],
            'summary' => $validated['summary'],
            'inclusions' => $this->parseLines($validated['inclusions_text'] ?? ''),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.packages.index')->with('admin_success', 'Package created successfully.');
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        $package->update([
            'name' => $validated['name'],
            'eyebrow' => $validated['eyebrow'],
            'pricing_label' => $validated['pricing_label'],
            'summary' => $validated['summary'],
            'inclusions' => $this->parseLines($validated['inclusions_text'] ?? ''),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.packages.index')->with('admin_success', 'Package updated successfully.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return back()->with('admin_success', 'Package deleted.');
    }

    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'eyebrow' => ['required', 'string', 'max:120'],
            'pricing_label' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:1200'],
            'inclusions_text' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function parseLines(string $raw): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
    }
}
