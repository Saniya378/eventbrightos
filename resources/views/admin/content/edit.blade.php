@extends('layouts.admin')

@section('title', 'Homepage Content — Admin')
@section('page_title', 'Homepage Banners & Promotional Content')

@section('content')
    <div class="eb-stat-card" style="max-width: 780px;">
        <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Hero Banner</h2>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label for="hero_eyebrow" class="form-label eb-form-label">Hero Eyebrow *</label>
                    <input type="text" class="form-control eb-form-control" id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings['hero_eyebrow']) }}" required>
                </div>
                <div class="col-12">
                    <label for="hero_subtitle" class="form-label eb-form-label">Hero Subtitle *</label>
                    <textarea class="form-control eb-form-control" id="hero_subtitle" name="hero_subtitle" rows="2" required>{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                </div>
                <div class="col-12">
                    <label for="hero_trust" class="form-label eb-form-label">Hero Bottom Note *</label>
                    <input type="text" class="form-control eb-form-control" id="hero_trust" name="hero_trust" value="{{ old('hero_trust', $settings['hero_trust']) }}" required>
                </div>
                <div class="col-12">
                    <label for="hero_image_file" class="form-label eb-form-label">Hero Background Photo (Optional)</label>
                    <input type="file" class="form-control eb-form-control" id="hero_image_file" name="hero_image_file" accept=".jpg,.jpeg,.png,.webp">
                    <div class="mt-2">
                        <img src="{{ asset($settings['hero_image']) }}" alt="Current hero banner" class="rounded" style="height: 80px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <hr class="eb-border-subtle my-4">

            <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Promotional CTA Banner</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label for="promo_eyebrow" class="form-label eb-form-label">CTA Eyebrow *</label>
                    <input type="text" class="form-control eb-form-control" id="promo_eyebrow" name="promo_eyebrow" value="{{ old('promo_eyebrow', $settings['promo_eyebrow']) }}" required>
                </div>
                <div class="col-md-7">
                    <label for="promo_cta_text" class="form-label eb-form-label">CTA Button Label *</label>
                    <input type="text" class="form-control eb-form-control" id="promo_cta_text" name="promo_cta_text" value="{{ old('promo_cta_text', $settings['promo_cta_text']) }}" required>
                </div>
                <div class="col-12">
                    <label for="promo_title" class="form-label eb-form-label">CTA Headline *</label>
                    <input type="text" class="form-control eb-form-control" id="promo_title" name="promo_title" value="{{ old('promo_title', $settings['promo_title']) }}" required>
                </div>
            </div>

            <hr class="eb-border-subtle my-4">

            <h2 class="h6 fw-bold mb-3" style="color: var(--eb-navy);">Venue Transformation (Before &amp; After Slider)</h2>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label for="transformation_title" class="form-label eb-form-label">Section Title</label>
                    <input type="text" class="form-control eb-form-control" id="transformation_title" name="transformation_title" value="{{ old('transformation_title', $settings['transformation_title']) }}">
                </div>
                <div class="col-12">
                    <label for="transformation_subtitle" class="form-label eb-form-label">Section Subtitle</label>
                    <textarea class="form-control eb-form-control" id="transformation_subtitle" name="transformation_subtitle" rows="2">{{ old('transformation_subtitle', $settings['transformation_subtitle']) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="transformation_before_file" class="form-label eb-form-label">Before Setup Photo</label>
                    <input type="file" class="form-control eb-form-control" id="transformation_before_file" name="transformation_before_file" accept=".jpg,.jpeg,.png,.webp">
                    <div class="mt-2">
                        <img src="{{ asset($settings['transformation_before_image']) }}" alt="Before setup preview" class="rounded border" style="height: 90px; width: 140px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="transformation_after_file" class="form-label eb-form-label">After Setup Photo</label>
                    <input type="file" class="form-control eb-form-control" id="transformation_after_file" name="transformation_after_file" accept=".jpg,.jpeg,.png,.webp">
                    <div class="mt-2">
                        <img src="{{ asset($settings['transformation_after_image']) }}" alt="After setup preview" class="rounded border" style="height: 90px; width: 140px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn eb-btn-gold">Save Homepage Content</button>
        </form>
    </div>
@endsection
