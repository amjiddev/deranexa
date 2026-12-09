{{-- FAQs Component --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Get answers to common questions</p>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                @if($faqs && count($faqs) > 0)
                    <div class="accordion" id="faqAccordion">
                        @foreach($faqs as $index => $faq)
                            <div class="accordion-item" style="background-color: var(--dn-card-bg); border: 1px solid var(--dn-border); margin-bottom: 1rem; border-radius: 0.5rem;">
                                <h2 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse{{ $index }}" 
                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                            aria-controls="collapse{{ $index }}"
                                            style="background-color: var(--dn-card-bg); color: var(--dn-gold); font-weight: 600;">
                                        <i class="fas fa-plus me-2"></i>{{ $faq['question'] ?? '' }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}" 
                                     class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                     aria-labelledby="heading{{ $index }}" 
                                     data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="background-color: rgba(201, 169, 110, 0.05); border-top: 1px solid var(--dn-border); color: var(--dn-text); line-height: 1.8;">
                                        {{ $faq['answer'] ?? '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info" style="background-color: rgba(201, 169, 110, 0.1); border: 1px solid rgba(201, 169, 110, 0.3); color: var(--dn-text);">
                        <i class="fas fa-info-circle me-2"></i>FAQs not configured yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    .accordion-button {
        padding: 1.25rem !important;
        font-size: 1.05rem !important;
    }

    .accordion-button:not(.collapsed) {
        background-color: rgba(201, 169, 110, 0.1) !important;
        color: var(--dn-gold) !important;
        box-shadow: none !important;
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 0.25rem rgba(201, 169, 110, 0.25) !important;
        border-color: rgba(201, 169, 110, 0.5) !important;
    }

    .accordion-button::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23C9A96E'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
    }
</style>
