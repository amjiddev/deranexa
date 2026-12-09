@extends('layouts.frontend')

@section('title', seo_title('Contact Us'))
@section('meta_description', seo_description('Get in touch with our team. Contact us for inquiries and support.'))
@section('canonical', seo_canonical(route('contact.index')))

@section('og_type', 'website')
@section('og_title', 'Contact ' . setting('site_name', 'DeraNexa'))

@section('schema', json_encode(\App\Helpers\SeoHelper::localBusinessSchema()))

@section('content')

@php
    $contactSettings = \App\Models\ContactPageSettings::getInstance();
@endphp

{{-- Hero Section --}}
@include('components.hero', [
    'title' => $contactSettings->hero_title ?? 'Get In Touch',
    'subtitle' => $contactSettings->hero_description ?? 'We\'d love to hear from you. Contact us today.',
    'image' => $contactSettings->getHeroImageUrl(),
    'mobileImage' => $contactSettings->getHeroMobileImageUrl(),
])

{{-- Contact Content --}}
<section class="section-padding-lg">
    <div class="container">
        <div class="row g-4">
            {{-- Contact Information Card --}}
            <div class="col-md-4">
                <div class="contact-info-card" style="background: linear-gradient(135deg, rgba(201, 169, 110, 0.15) 0%, rgba(201, 169, 110, 0.08) 100%); border: 1px solid rgba(201, 169, 110, 0.3); border-radius: 12px; padding: 2rem; margin-bottom: 2rem;">
                    <div style="display: flex; flex-direction: column; gap: 2rem;">
                        {{-- Address --}}
                        <div class="info-item" style="display: flex; align-items: flex-start; gap: 1.5rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(201, 169, 110, 0.2);">
                            <div class="info-icon" style="width: 50px; height: 50px; background: rgba(201, 169, 110, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt" style="color: var(--dn-gold); font-size: 1.5rem;"></i>
                            </div>
                            <div style="flex: 1; text-align: left;">
                                <h5 class="gold-accent" style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Address</h5>
                                <p style="color: var(--dn-text-muted); font-size: 0.95rem; margin: 0;">{{ setting('address', 'No address set') }}</p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="info-item" style="display: flex; align-items: flex-start; gap: 1.5rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(201, 169, 110, 0.2);">
                            <div class="info-icon" style="width: 50px; height: 50px; background: rgba(201, 169, 110, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-envelope" style="color: var(--dn-gold); font-size: 1.5rem;"></i>
                            </div>
                            <div style="flex: 1; text-align: left;">
                                <h5 class="gold-accent" style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Email</h5>
                                <a href="mailto:{{ setting('site_email', 'info@example.com') }}" style="color: var(--dn-text-muted); text-decoration: none; font-size: 0.95rem;">{{ setting('site_email', 'info@example.com') }}</a>
                            </div>
                        </div>

                        {{-- WhatsApp only (phone number is shown only as WhatsApp, never as a phone/call number) --}}
                        <div class="info-item" style="display: flex; align-items: flex-start; gap: 1.5rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(201, 169, 110, 0.2);">
                            <div class="info-icon" style="width: 50px; height: 50px; background: rgba(201, 169, 110, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fab fa-whatsapp" style="color: var(--dn-gold); font-size: 1.5rem;"></i>
                            </div>
                            <div style="flex: 1; text-align: left;">
                                <h5 class="gold-accent" style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">WhatsApp</h5>
                                <a href="https://wa.me/923239123800" target="_blank" rel="noopener" style="color: var(--dn-text-muted); text-decoration: none; font-size: 0.95rem;">{{ setting('phone', '+1234567890') }}</a>
                            </div>
                        </div>

                        {{-- Working Hours --}}
                        <div class="info-item" style="display: flex; align-items: flex-start; gap: 1.5rem;">
                            <div class="info-icon" style="width: 50px; height: 50px; background: rgba(201, 169, 110, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-clock" style="color: var(--dn-gold); font-size: 1.5rem;"></i>
                            </div>
                            <div style="flex: 1; text-align: left;">
                                <h5 class="gold-accent" style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Working Hours</h5>
                                <p style="color: var(--dn-text-muted); font-size: 0.95rem; margin: 0;">Mon-Sat 10am-6pm</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <ul class="nav nav-tabs" id="contactTabs" role="tablist" style="border-bottom: 2px solid rgba(201, 169, 110, 0.2); margin-bottom: 2rem; gap: 1rem;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active gold-accent" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-pane" type="button" role="tab">
                            <i class="fas fa-envelope me-2"></i>Contact
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link gold-accent" id="project-tab" data-bs-toggle="tab" data-bs-target="#project-pane" type="button" role="tab">
                            <i class="fas fa-briefcase me-2"></i>Project Request
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link gold-accent" id="question-tab" data-bs-toggle="tab" data-bs-target="#question-pane" type="button" role="tab">
                            <i class="fas fa-question-circle me-2"></i>Question
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="contactTabContent">
                    {{-- Contact Form Tab --}}
                    <div class="tab-pane fade show active" id="contact-pane" role="tabpanel">
                        @livewire('contact-form-component')
                    </div>

                    {{-- Project Request Tab --}}
                    <div class="tab-pane fade" id="project-pane" role="tabpanel">
                        @livewire('project-request-form-component')
                    </div>

                    {{-- Question Tab --}}
                    <div class="tab-pane fade" id="question-pane" role="tabpanel">
                        <div style="background-color: #1a1a1a; border: 1px solid rgba(201, 169, 110, 0.2); border-radius: 0.5rem; padding: 2rem;">
                            <h5 class="gold-accent mb-3" style="font-family: 'Playfair Display';">
                                <i class="fas fa-question-circle me-2"></i>Have a Question?
                            </h5>
                            <p style="color: var(--dn-text-muted); margin-bottom: 2rem;">
                                Ask us anything about our services. We'll get back to you within 24 hours.
                            </p>
                            <form id="questionFormContact" class="needs-validation">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="contact_q_name" class="form-label gold-accent">Full Name</label>
                                        <input type="text" class="form-control" id="contact_q_name" name="name" placeholder="Your name" required style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="contact_q_email" class="form-label gold-accent">Email</label>
                                        <input type="email" class="form-control" id="contact_q_email" name="email" placeholder="your@email.com" required style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text);">
                                    </div>
                                    <div class="col-12">
                                        <label for="contact_q_message" class="form-label gold-accent">Question</label>
                                        <textarea class="form-control" id="contact_q_message" name="question" rows="5" placeholder="What would you like to know?" required style="background-color: rgba(201, 169, 110, 0.05); border-color: rgba(201, 169, 110, 0.2); color: var(--dn-text); resize: none;"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-gold w-100" id="submitContactQuestionBtn">
                                            <i class="fas fa-send me-2"></i>Send Question
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
@include('components.cta')

@endsection

@push('styles')
<style>
    .contact-info-card {
        transition: all 0.3s ease;
    }

    .contact-info-card:hover {
        border-color: rgba(201, 169, 110, 0.5);
        background: linear-gradient(135deg, rgba(201, 169, 110, 0.2) 0%, rgba(201, 169, 110, 0.1) 100%);
    }

    .info-item {
        transition: all 0.3s ease;
    }

    .info-item a {
        transition: all 0.3s ease;
    }

    .info-item a:hover {
        color: var(--dn-gold) !important;
    }

    .info-item:last-child {
        padding-bottom: 0 !important;
        border-bottom: none !important;
    }

    @media (max-width: 768px) {
        .contact-info-card {
            padding: 1.5rem !important;
        }

        .info-item {
            gap: 1rem !important;
            padding-bottom: 1.5rem !important;
        }

        .info-item h5 {
            font-size: 0.95rem !important;
        }

        .info-item p,
        .info-item a {
            font-size: 0.9rem !important;
        }

        .info-icon {
            width: 45px !important;
            height: 45px !important;
        }

        .info-icon i {
            font-size: 1.2rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle tab activation based on URL hash
    const hash = window.location.hash;
    if (hash) {
        const tabPane = document.querySelector(hash);
        const tabButton = document.querySelector(`[data-bs-target="${hash}"]`);
        
        if (tabPane && tabButton) {
            document.querySelectorAll('.nav-link.active').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-pane.active').forEach(pane => pane.classList.remove('active', 'show'));
            
            tabButton.classList.add('active');
            tabPane.classList.add('active', 'show');
        }
    }

    // Handle Contact Page Question Form Submission
    const contactQuestionForm = document.getElementById('questionFormContact');
    if (contactQuestionForm) {
        contactQuestionForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitContactQuestionBtn');
            const recaptchaSiteKey = '{{ config("services.recaptcha.site_key") }}';

            if (!submitBtn) {
                return;
            }

            if (submitBtn.disabled || submitBtn.dataset.submitting === 'true') {
                return;
            }

            if (!this.checkValidity()) {
                this.classList.add('was-validated');
                return;
            }

            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.dataset.submitting = 'true';
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sending...';

            const form = this;

            try {
                let formData = new FormData(form);

                if (recaptchaSiteKey && window.grecaptcha && window.grecaptcha.execute) {
                    const token = await new Promise((resolve, reject) => {
                        window.grecaptcha.ready(() => {
                            window.grecaptcha.execute(recaptchaSiteKey, { action: 'question' })
                                .then(resolve)
                                .catch(reject);
                        });
                    });
                    if (token) {
                        formData.set('g-recaptcha-response', token);
                    }
                }

                const response = await fetch('{{ route("contact.submit-question") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast('Success', data.message || 'Your question has been submitted successfully!', 'success', 4000);
                    form.reset();
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showToast('Error', data.message || 'Failed to submit question', 'error', 4000);
                }
            } catch (error) {
                showToast('Error', 'An error occurred. Please try again.', 'error', 4000);
            } finally {
                submitBtn.disabled = false;
                submitBtn.dataset.submitting = 'false';
                submitBtn.innerHTML = originalBtnText;
            }
        });
    }
});
</script>
@endpush
