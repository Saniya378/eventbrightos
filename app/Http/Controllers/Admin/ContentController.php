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
                'transformation_title' => SiteSetting::getValue('transformation_title', 'See how we transform an empty space.'),
                'transformation_subtitle' => SiteSetting::getValue('transformation_subtitle', 'Drag the slider left or right to compare a bare venue before setup with our signature lit floral & stage transformation.'),
                'transformation_before_image' => SiteSetting::getValue('transformation_before_image', 'images/themes/venue-before.jpg'),
                'transformation_after_image' => SiteSetting::getValue('transformation_after_image', 'images/themes/venue-after.jpg'),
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
            'transformation_title' => ['nullable', 'string', 'max:200'],
            'transformation_subtitle' => ['nullable', 'string', 'max:400'],
            'transformation_before_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'transformation_after_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        foreach (['hero_eyebrow', 'hero_subtitle', 'hero_trust', 'promo_eyebrow', 'promo_title', 'promo_cta_text'] as $key) {
            SiteSetting::setValue($key, $validated[$key]);
        }

        if (!empty($validated['transformation_title'])) {
            SiteSetting::setValue('transformation_title', $validated['transformation_title']);
        }
        if (!empty($validated['transformation_subtitle'])) {
            SiteSetting::setValue('transformation_subtitle', $validated['transformation_subtitle']);
        }

        foreach ([
            'hero_image_file' => 'hero_image',
            'transformation_before_file' => 'transformation_before_image',
            'transformation_after_file' => 'transformation_after_image',
        ] as $inputKey => $settingKey) {
            if ($request->hasFile($inputKey)) {
                $old = SiteSetting::getValue($settingKey);
                if ($old && str_starts_with($old, 'storage/')) {
                    Storage::disk('public')->delete(substr($old, 8));
                }
                $path = 'storage/' . $request->file($inputKey)->store('banners', 'public');
                SiteSetting::setValue($settingKey, $path);
            }
        }

        return back()->with('admin_success', 'Homepage banner, transformation slider, and promotional content updated.');
    }
}
