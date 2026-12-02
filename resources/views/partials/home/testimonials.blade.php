<section class="eb-section eb-bg-white" id="testimonials">
    <div class="container">
        <div class="mb-5">
            <p class="eb-eyebrow mb-2">CLIENT STORIES</p>
            <h2 class="eb-section-title mb-2">Experiences worth talking about.</h2>
            <p class="eb-section-subtitle mb-0">
                Kind words from the hosts, couples, and teams we&rsquo;ve had the privilege to serve.
            </p>
        </div>

        <div class="row g-4">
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
    </div>
</section>
