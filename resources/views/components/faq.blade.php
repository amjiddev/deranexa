{{-- FAQ Accordion Component --}}
@php
    $settings = $settings ?? $landingSettings ?? \App\Models\LandingPageSettings::getInstance();
    $faqTitle = $settings->faq_section_title ?: 'Frequently Asked Questions';
    $faqDescription = $settings->faq_section_description ?: 'Find answers to common questions about our services and solutions';
@endphp
<section class="faq-section section-padding-lg" style="background-color: var(--dn-dark);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">{{ $faqTitle }}</h2>
                <p class="section-subtitle">{{ $faqDescription }}</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion faq-accordion" id="faqAccordion">
                    @forelse($faqs as $index => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHeading{{ $index }}">
                                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-controls="faqCollapse{{ $index }}">
                                    {{ $faq->question }}
                                </button>
                            </h3>
                            <div id="faqCollapse{{ $index }}"
                                 class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                 aria-labelledby="faqHeading{{ $index }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">{!! $faq->sanitized_answer !!}</div>
                            </div>
                        </div>
                    @empty
                        <div class="faq-empty-state">
                            <i class="fas fa-question-circle"></i>
                            <p>No FAQs available at the moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* FAQ Section Styling */
.faq-section {
    position: relative;
}

.faq-accordion {
    background: transparent;
}

.faq-accordion .accordion-item {
    background-color: var(--dn-card-bg);
    border: 1px solid var(--dn-border);
    border-radius: 0.5rem;
    margin-bottom: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-accordion .accordion-item:last-child {
    margin-bottom: 0;
}

.faq-accordion .accordion-item:hover {
    border-color: var(--dn-gold);
    box-shadow: 0 4px 16px rgba(201, 169, 110, 0.1);
}

.faq-accordion .accordion-button {
    background-color: transparent;
    color: var(--dn-text);
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    padding: 1.25rem 1.5rem;
    border: none;
    box-shadow: none;
    transition: all 0.3s ease;
}

.faq-accordion .accordion-button:not(.collapsed) {
    background-color: rgba(201, 169, 110, 0.1);
    color: var(--dn-gold);
    box-shadow: none;
}

.faq-accordion .accordion-button:focus {
    box-shadow: none;
    border-color: transparent;
}

.faq-accordion .accordion-button::after {
    background-image: none;
    content: '\f078';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    color: var(--dn-gold);
    font-size: 1rem;
    transition: transform 0.3s ease;
}

.faq-accordion .accordion-button:not(.collapsed)::after {
    transform: rotate(180deg);
}

.faq-accordion .accordion-body {
    padding: 1.5rem;
    background-color: transparent;
    color: var(--dn-text);
    font-size: 1rem;
    line-height: 1.8;
    border-top: 1px solid var(--dn-border);
}



/* Responsive */
@media (max-width: 768px) {
    .faq-accordion .accordion-button {
        font-size: 1rem;
        padding: 1rem 1.25rem;
    }
    
    .faq-accordion .accordion-body {
        padding: 1.25rem;
        font-size: 0.95rem;
    }
}

/* Empty state styling */
.faq-empty-state {
    text-align: center;
    padding: 3rem 1rem;
}

.faq-empty-state i {
    font-size: 3rem;
    color: var(--dn-text-muted);
    margin-bottom: 1rem;
}

.faq-empty-state p {
    color: var(--dn-text-muted);
    font-size: 1.1rem;
}

</style>
