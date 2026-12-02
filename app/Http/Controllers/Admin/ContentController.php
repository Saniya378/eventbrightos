<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function edit(): View
    {
        return view('admin.content.edit', [
            'settings' => [
                'hero_eyebrow' => SiteSetting::getValue('hero_eyebrow', 'BESPOKE EVENT PLANNING & DESIGN'),
                'hero_subtitle' => SiteSetting::getValue('hero_subtitle', 'We craft tailored weddings, corporate gatherings, and milestone celebrations with precision, warmth, and timeless aesthetic detail.'),
                'hero_trust' => SiteSetting::getValue('hero_trust', 'Bespoke planning, spatial design & seamless on-site direction'),
                'hero_image' => SiteSetting::getValue('hero_image', 'images/hero-event.jpg'),
                'promo_eyebrow' => SiteSetting::getValue('promo_eyebrow', 'READY TO BEGIN?'),
                'promo_title' => SiteSetting::getValue('promo_title', 'Your next memorable event starts with a conversation.'),
                'promo_cta_text' => SiteSetting::getValue('promo_cta_text', 'Book a Consultation'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'hero_trust' => ['required', 'string', 'max:160'],
            'promo_eyebrow' => ['required', 'string', 'max:100'],
            'promo_title' => ['required', 'string', 'max:200'],
            'promo_cta_text' => ['required', 'string', 'max:80'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        foreach (['hero_eyebrow', 'hero_subtitle', 'hero_trust', 'promo_eyebrow', 'promo_title', 'promo_cta_text'] as $key) {
            SiteSetting::setValue($key, $validated[$key]);
        }

        if ($request->hasFile('hero_image_file')) {
            $old = SiteSetting::getValue('hero_image');
            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(substr($old, 8));
            }
            $path = 'storage/' . $request->file('hero_image_file')->store('banners', 'public');
            SiteSetting::setValue('hero_image', $path);
        }

        return back()->with('admin_success', 'Homepage banner and promotional content updated.');
    }
}
