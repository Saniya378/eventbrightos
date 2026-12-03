<section class="eb-section eb-bg-cream eb-reveal" id="budget-estimator">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <p class="eb-eyebrow mb-2">INSTANT PLANNING TOOL</p>
                <h2 class="eb-section-title mb-3">Estimate your celebration budget in seconds.</h2>
                <p class="eb-body-copy mb-4">
                    Select your occasion, guest count, and styling level to get an instant ballpark estimate—then lock it in for a tailored consultation.
                </p>

                <div class="eb-estimator-result-card">
                    <span class="eb-meta-label text-muted">ESTIMATED INVESTMENT RANGE</span>
                    <div class="eb-estimator-price my-2" id="ebEstPrice">Rs. 135,000 – 170,000</div>
                    <p class="small text-muted mb-3" id="ebEstTierNote">
                        Recommended: <strong class="text-dark" id="ebEstPackageName">Signature Full Styling</strong> for <strong class="text-dark" id="ebEstGuestBadge">200</strong> guests
                    </p>
                    <a href="{{ route('contact') }}" id="ebEstBookLink" class="btn eb-btn-gold w-100">
                        Lock This Estimate &amp; Book <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="eb-contact-form-card shadow-sm">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="ebEstOccasion" class="form-label eb-form-label">1. Select Occasion</label>
                            <select id="ebEstOccasion" class="form-select eb-form-control">
                                <option value="Mehndi Ceremony" data-base="75000">Mehndi Ceremony</option>
                                <option value="Mayoun Setup" data-base="50000">Mayoun Setup</option>
                                <option value="Nikkah Ceremony" data-base="80000">Nikkah Ceremony</option>
                                <option value="Barat Reception" data-base="130000" selected>Barat Reception</option>
                                <option value="Walima Reception" data-base="110000">Walima Reception</option>
                                <option value="Engagement Party" data-base="60000">Engagement Party</option>
                                <option value="Birthday Celebrations" data-base="35000">Birthday Celebrations</option>
                                <option value="Anniversary Celebrations" data-base="45000">Anniversary Celebrations</option>
                                <option value="Corporate & Stage Conferences" data-base="95000">Corporate &amp; Stage</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="ebEstGuestsRange" class="form-label eb-form-label d-flex justify-content-between">
                                <span>2. Expected Guests</span>
                                <span class="eb-text-gold fw-bold" id="ebEstGuestsVal">200 Guests</span>
                            </label>
                            <input type="range" class="form-range eb-range-gold" id="ebEstGuestsRange" min="50" max="1000" step="25" value="200">
                            <div class="d-flex justify-content-between small text-muted">
                                <span>50</span>
                                <span>500</span>
                                <span>1000+</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <span class="form-label eb-form-label d-block">3. Styling &amp; Production Tier</span>
                            <div class="row g-2" id="ebEstTiers">
                                <div class="col-sm-4">
                                    <input type="radio" class="btn-check" name="ebEstTier" id="tierEssential" value="0.75" data-label="Essential Coordination">
                                    <label class="btn eb-tier-btn w-100 h-100" for="tierEssential">
                                        <strong>Essential</strong>
                                        <span class="d-block small text-muted">Clean &amp; coordinated</span>
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <input type="radio" class="btn-check" name="ebEstTier" id="tierSignature" value="1" data-label="Signature Full Styling" checked>
                                    <label class="btn eb-tier-btn w-100 h-100" for="tierSignature">
                                        <strong>Signature</strong>
                                        <span class="d-block small text-muted">Custom floral &amp; stage</span>
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <input type="radio" class="btn-check" name="ebEstTier" id="tierRoyal" value="1.45" data-label="Royal Bespoke Production">
                                    <label class="btn eb-tier-btn w-100 h-100" for="tierRoyal">
                                        <strong>Royal Bespoke</strong>
                                        <span class="d-block small text-muted">Full luxury production</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <span class="form-label eb-form-label d-block">4. Optional Enhancements</span>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input eb-est-addon" type="checkbox" value="Stage & Venue Setup" data-cost="25000" id="estAddonStage" checked>
                                        <label class="form-check-label small" for="estAddonStage">Custom Stage &amp; Floral Arch</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input eb-est-addon" type="checkbox" value="Sound & Lighting" data-cost="18000" id="estAddonSound">
                                        <label class="form-check-label small" for="estAddonSound">Ambient Lighting &amp; Sound</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input eb-est-addon" type="checkbox" value="Photography & Videography" data-cost="35000" id="estAddonPhoto">
                                        <label class="form-check-label small" for="estAddonPhoto">Photography &amp; Cinematic Film</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input eb-est-addon" type="checkbox" value="Catering Coordination" data-cost="25000" id="estAddonCatering">
                                        <label class="form-check-label small" for="estAddonCatering">Catering &amp; Hospitality Flow</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
