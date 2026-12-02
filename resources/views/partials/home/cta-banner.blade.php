@php
    $promoEyebrow = \App\Models\SiteSetting::getValue('promo_eyebrow', 'READY TO BEGIN?');
    $promoTitle = \App\Models\SiteSetting::getValue('promo_title', 'Your next memorable event starts with a conversation.');
    $promoCta = \App\Models\SiteSetting::getValue('promo_cta_text', 'Book a Consultation');
@endphp
<section class="eb-cta-banner" id="contact">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <p class="eb-eyebrow eb-text-gold-light mb-2">{{ $promoEyebrow }}</p>
                <h2 class="eb-cta-title mb-0">{{ $promoTitle }}</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <button type="button" class="btn eb-btn-gold" data-bs-toggle="modal" data-bs-target="#consultationModal">
                    {{ $promoCta }} <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Consultation Inquiry Modal (Posts to MySQL-backed Contact Route) --}}
<div class="modal fade" id="consultationModal" tabindex="-1" aria-labelledby="consultationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content eb-modal-content">
            <div class="modal-header border-0 pb-0">
                <div>
                    <p class="eb-eyebrow mb-1">START PLANNING</p>
                    <h5 class="modal-title eb-modal-title" id="consultationModalLabel">Book a Consultation</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="modalClientName" class="form-label eb-form-label">Full Name *</label>
                            <input type="text" class="form-control eb-form-control" id="modalClientName" name="name" placeholder="e.g. Jordan Taylor" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="modalClientPhone" class="form-label eb-form-label">Phone Number *</label>
                            <input type="tel" class="form-control eb-form-control" id="modalClientPhone" name="phone" placeholder="e.g. 0310 9436724" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="modalClientEmail" class="form-label eb-form-label">Email Address (Optional)</label>
                            <input type="email" class="form-control eb-form-control" id="modalClientEmail" name="email" placeholder="you@example.com">
                        </div>
                        <div class="col-sm-6">
                            <label for="modalExpectedGuests" class="form-label eb-form-label">Expected Guests</label>
                            <input type="number" class="form-control eb-form-control" id="modalExpectedGuests" name="expected_guests" min="1" placeholder="e.g. 150">
                        </div>
                        <div class="col-sm-6">
                            <label for="modalEventType" class="form-label eb-form-label">Event Type *</label>
                            <select class="form-select eb-form-control" id="modalEventType" name="event_type" required>
                                <option value="" selected disabled>Select an occasion...</option>
                                <option value="Stage & Corporate Conferences">Stage &amp; Corporate Conferences</option>
                                <option value="Weddings & Gala Celebrations">Weddings &amp; Gala Celebrations</option>
                                <option value="Private & Social Soirées">Private &amp; Social Soir&eacute;es</option>
                                <option value="Custom Celebration">Custom Celebration</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="modalEventDate" class="form-label eb-form-label">Preferred Date</label>
                            <input type="text" class="form-control eb-form-control" id="modalEventDate" name="event_date" placeholder="e.g. Autumn 2026">
                        </div>
                        <div class="col-12">
                            <label for="modalEventLocation" class="form-label eb-form-label">Event Location / City *</label>
                            <input type="text" class="form-control eb-form-control" id="modalEventLocation" name="event_location" placeholder="e.g. Gilgit or Venue Name" required>
                        </div>
                        <div class="col-12">
                            <label for="modalEventNotes" class="form-label eb-form-label">Tell us about your vision *</label>
                            <textarea class="form-control eb-form-control" id="modalEventNotes" name="message" rows="3" placeholder="Guest count, location, or inspiration..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn eb-btn-gold w-100">
                                Request Consultation <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
