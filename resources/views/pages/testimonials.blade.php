@extends('layouts.app')

@section('title', 'Client Testimonials — Eventbrightos')
@section('meta_description', 'Read verified client reviews and share your experience with Eventbrightos event planning and design services.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'CLIENT STORIES',
        'title' => 'Experiences worth talking about.',
        'subtitle' => 'Genuine words from clients who trusted Eventbrightos with their celebrations and gatherings.',
        'currentLabel' => 'Testimonials',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            @if (empty($testimonials))
                <div class="eb-note-banner text-center py-5 mb-5">
                    <i class="bi bi-chat-quote eb-text-gold fs-1 mb-3 d-block"></i>
                    <h2 class="eb-card-title mb-2">Verified Client Reviews Coming Soon</h2>
                    <p class="eb-card-desc mb-0 mx-auto" style="max-width: 520px;">
                        We publish only genuine reviews submitted by our clients and approved for display. Have you worked with Eventbrightos? Share your feedback below.
                    </p>
                </div>
            @else
                <div class="row g-4 mb-5">
                    @foreach ($testimonials as $testimonial)
                        <div class="col-md-6 col-lg-4">
                            <blockquote class="eb-testimonial-card h-100 d-flex flex-column justify-content-between mb-0">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="eb-quote-icon" aria-hidden="true">
                                            <i class="bi bi-quote"></i>
                                        </div>
                                        @if (!empty($testimonial['rating']))
                                            <div class="small eb-text-gold" aria-label="{{ $testimonial['rating'] }} out of 5 stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="bi {{ $i <= $testimonial['rating'] ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                    <p class="eb-testimonial-quote mb-4">
                                        &ldquo;{{ $testimonial['quote'] }}&rdquo;
                                    </p>
                                </div>
                                <footer class="eb-testimonial-author pt-3 border-top eb-border-subtle">
                                    <span class="eb-author-name">{{ $testimonial['author'] }}</span>
                                    <span class="eb-author-role">{{ $testimonial['event'] }}</span>
                                </footer>
                            </blockquote>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Customer Review Submission Form --}}
            <div class="row justify-content-center eb-reveal">
                <div class="col-lg-8">
                    <div class="eb-contact-form-card shadow-sm">
                        <p class="eb-eyebrow mb-2">LEAVE A REVIEW</p>
                        <h2 class="eb-section-title fs-3 mb-2">Share your experience with Eventbrightos</h2>
                        <p class="eb-card-desc mb-4">Your feedback is reviewed by our team before being published on the website.</p>

                        @if (session('testimonial_success'))
                            <div class="alert alert-success border-0 mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>{{ session('testimonial_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 mb-4" role="alert">
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('testimonials.submit') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="reviewAuthor" class="form-label eb-form-label">Your Name *</label>
                                    <input type="text" class="form-control eb-form-control @error('author_name') is-invalid @enderror" id="reviewAuthor" name="author_name" value="{{ old('author_name') }}" placeholder="e.g. Ayesha &amp; Hamza" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="reviewEvent" class="form-label eb-form-label">Event / Occasion *</label>
                                    <input type="text" class="form-control eb-form-control @error('event_type') is-invalid @enderror" id="reviewEvent" name="event_type" value="{{ old('event_type') }}" placeholder="e.g. Wedding, Gilgit" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="reviewRating" class="form-label eb-form-label">Rating *</label>
                                    <select class="form-select eb-form-control" id="reviewRating" name="rating" required>
                                        @for ($r = 5; $r >= 1; $r--)
                                            <option value="{{ $r }}" {{ (int) old('rating', 5) === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="reviewQuote" class="form-label eb-form-label">Your Review *</label>
                                    <textarea class="form-control eb-form-control @error('quote') is-invalid @enderror" id="reviewQuote" name="quote" rows="3" placeholder="Tell us about your experience..." required>{{ old('quote') }}</textarea>
                                </div>
                                <div class="col-12 pt-1">
                                    <button type="submit" class="btn eb-btn-gold">
                                        Submit Review <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.home.cta-banner')
@endsection
