<section class="eb-cta-banner" id="contact">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <p class="eb-eyebrow eb-text-gold-light mb-2">READY TO BEGIN?</p>
                <h2 class="eb-cta-title mb-0">
                    Your next memorable event<br class="d-none d-md-inline">
                    starts with a conversation.
                </h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <button type="button" class="btn eb-btn-gold" data-bs-toggle="modal" data-bs-target="#consultationModal">
                    Book a Consultation <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Consultation Inquiry Modal --}}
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
                <form id="ebConsultationForm" novalidate>
                    <div class="mb-3">
                        <label for="clientName" class="form-label eb-form-label">Full Name</label>
                        <input type="text" class="form-control eb-form-control" id="clientName" placeholder="e.g. Jordan Taylor" required>
                    </div>
                    <div class="mb-3">
                        <label for="clientEmail" class="form-label eb-form-label">Email Address</label>
                        <input type="email" class="form-control eb-form-control" id="clientEmail" placeholder="you@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="eventType" class="form-label eb-form-label">Event Type</label>
                        <select class="form-select eb-form-control" id="eventType" required>
                            <option value="" selected disabled>Select an occasion...</option>
                            <option value="Corporate Conference">Corporate Conference</option>
                            <option value="Wedding & Gala">Wedding &amp; Gala</option>
                            <option value="Private Soiree">Private &amp; Social Soir&eacute;e</option>
                            <option value="Other">Custom Celebration</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="eventNotes" class="form-label eb-form-label">Tell us about your vision</label>
                        <textarea class="form-control eb-form-control" id="eventNotes" rows="3" placeholder="Preferred date, guest count, or inspiration..."></textarea>
                    </div>
                    <div id="ebFormFeedback" class="alert alert-success d-none py-2 px-3 small mb-3" role="alert">
                        Thank you! Our planning team has received your inquiry and will reach out shortly.
                    </div>
                    <button type="submit" class="btn eb-btn-gold w-100">
                        Request Consultation <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
