@extends('layouts.app')

@section('title', 'Contact Us — Eventbrightos')
@section('meta_description', 'Book a consultation with Eventbrightos in Gilgit, Gilgit-Baltistan, Pakistan. Call 0310 9436724 or submit your event inquiry online.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'GET IN TOUCH',
        'title' => 'Your next memorable event starts with a conversation.',
        'subtitle' => 'Tell us a little about your occasion, preferred dates, and vision. Our planning team will respond with next steps.',
        'currentLabel' => 'Contact Us',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-5">
                {{-- Contact Form --}}
                <div class="col-lg-7">
                    <div class="eb-contact-form-card">
                        <p class="eb-eyebrow mb-2">INQUIRY FORM</p>
                        <h2 class="eb-section-title fs-3 mb-4">Book a Consultation</h2>

                        @if (session('contact_success'))
                            <div class="alert alert-success border-0 mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>{{ session('contact_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 mb-4" role="alert">
                                <p class="mb-1 fw-semibold">Please check the fields below:</p>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactName" class="form-label eb-form-label">Full Name *</label>
                                    <input type="text" class="form-control eb-form-control @error('name') is-invalid @enderror" id="contactName" name="name" value="{{ old('name') }}" placeholder="e.g. Ali Khan" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label eb-form-label">Phone Number *</label>
                                    <input type="tel" class="form-control eb-form-control @error('phone') is-invalid @enderror" id="contactPhone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 0310 9436724" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label eb-form-label">Email Address *</label>
                                    <input type="email" class="form-control eb-form-control @error('email') is-invalid @enderror" id="contactEmail" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEventType" class="form-label eb-form-label">Event Type *</label>
                                    <select class="form-select eb-form-control @error('event_type') is-invalid @enderror" id="contactEventType" name="event_type" required>
                                        <option value="" disabled {{ old('event_type') ? '' : 'selected' }}>Select an occasion...</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service['title'] }}" {{ old('event_type') === $service['title'] ? 'selected' : '' }}>
                                                {{ $service['title'] }}
                                            </option>
                                        @endforeach
                                        <option value="Custom Celebration" {{ old('event_type') === 'Custom Celebration' ? 'selected' : '' }}>Custom Celebration</option>
                                    </select>
                                    @error('event_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEventDate" class="form-label eb-form-label">Preferred Event Date</label>
                                    <input type="text" class="form-control eb-form-control @error('event_date') is-invalid @enderror" id="contactEventDate" name="event_date" value="{{ old('event_date') }}" placeholder="e.g. October 18, 2026">
                                    @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="contactLocation" class="form-label eb-form-label">Event Location / Venue</label>
                                    <input type="text" class="form-control eb-form-control @error('event_location') is-invalid @enderror" id="contactLocation" name="event_location" value="{{ old('event_location') }}" placeholder="e.g. Gilgit or Venue Name">
                                    @error('event_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label for="contactBudget" class="form-label eb-form-label">Estimated Budget (Optional)</label>
                                    <input type="text" class="form-control eb-form-control @error('estimated_budget') is-invalid @enderror" id="contactBudget" name="estimated_budget" value="{{ old('estimated_budget') }}" placeholder="Share your approximate budget or leave blank to discuss">
                                    @error('estimated_budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label for="contactMessage" class="form-label eb-form-label">Tell us about your vision *</label>
                                    <textarea class="form-control eb-form-control @error('message') is-invalid @enderror" id="contactMessage" name="message" rows="4" placeholder="Estimated guest count, venue ideas, or goals for your event..." required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn eb-btn-gold">
                                        Send Inquiry <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Direct Contact Details --}}
                <div class="col-lg-5">
                    <div class="eb-sidebar-card h-100">
                        <p class="eb-eyebrow mb-2">DIRECT CONTACT</p>
                        <h3 class="eb-card-title fs-4 mb-3">We&rsquo;d love to hear from you.</h3>
                        <p class="eb-body-copy mb-4">
                            Reach out by phone or via our official Facebook page, or use the inquiry form to share early details about your upcoming gathering.
                        </p>

                        <ul class="list-unstyled eb-contact-details mb-4">
                            <li>
                                <span class="eb-contact-icon"><i class="bi bi-telephone"></i></span>
                                <div>
                                    <span class="eb-meta-label">Phone</span>
                                    <a href="{{ config('eventbrightos.phone_href') }}" class="eb-meta-value text-decoration-none">{{ config('eventbrightos.phone') }}</a>
                                </div>
                            </li>
                            @if (config('eventbrightos.email'))
                                <li>
                                    <span class="eb-contact-icon"><i class="bi bi-envelope"></i></span>
                                    <div>
                                        <span class="eb-meta-label">Email</span>
                                        <a href="mailto:{{ config('eventbrightos.email') }}" class="eb-meta-value text-decoration-none">{{ config('eventbrightos.email') }}</a>
                                    </div>
                                </li>
                            @endif
                            <li>
                                <span class="eb-contact-icon"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <span class="eb-meta-label">Location</span>
                                    <span class="eb-meta-value">{{ config('eventbrightos.location') }}</span>
                                </div>
                            </li>
                            <li>
                                <span class="eb-contact-icon"><i class="bi bi-facebook"></i></span>
                                <div>
                                    <span class="eb-meta-label">Facebook</span>
                                    <a href="{{ config('eventbrightos.facebook_url') }}" target="_blank" rel="noopener noreferrer" class="eb-meta-value text-decoration-none">
                                        {{ config('eventbrightos.facebook_label') }}
                                    </a>
                                </div>
                            </li>
                        </ul>

                        <div class="d-grid gap-2 mb-4">
                            <a href="{{ config('eventbrightos.phone_href') }}" class="btn eb-btn-gold">
                                <i class="bi bi-telephone me-2"></i> Call {{ config('eventbrightos.phone') }}
                            </a>
                            @if (config('eventbrightos.whatsapp_enabled') && config('eventbrightos.whatsapp_number'))
                                <a href="https://wa.me/{{ config('eventbrightos.whatsapp_number') }}?text=Hello%20Eventbrightos%2C%20I%20would%20like%20to%20inquire%20about%20planning%20an%20event."
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn eb-btn-whatsapp">
                                    <i class="bi bi-whatsapp me-2"></i> Chat on WhatsApp
                                </a>
                            @endif
                            <a href="{{ config('eventbrightos.facebook_url') }}" target="_blank" rel="noopener noreferrer" class="btn eb-btn-outline-dark">
                                <i class="bi bi-facebook me-2"></i> Visit Facebook Page
                            </a>
                        </div>

                        <hr class="eb-border-subtle my-4">

                        <p class="eb-eyebrow mb-2">WHAT HAPPENS NEXT</p>
                        <p class="eb-card-desc mb-0">
                            Once we receive your note, we&rsquo;ll schedule an introductory call to discuss your vision, timeline, and recommended planning scope.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
