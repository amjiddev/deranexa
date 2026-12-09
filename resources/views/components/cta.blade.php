{{-- Call-to-Action Component --}}
<section class="section-padding-lg" style="background: linear-gradient(135deg, var(--dn-dark) 0%, rgba(201, 169, 110, 0.1) 50%, var(--dn-dark) 100%); position: relative; overflow: hidden;">
    {{-- Decorative Elements --}}
    <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(201, 169, 110, 0.1) 0%, transparent 70%); pointer-events: none;"></div>
    <div style="position: absolute; bottom: -150px; left: -150px; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle, rgba(201, 169, 110, 0.08) 0%, transparent 70%); pointer-events: none;"></div>

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row align-items-center">
            <div class="col-lg-9 mx-auto mb-4 mb-lg-0">

                @php
                    // Check if we're on the contact page
                    $isContactPage = Route::currentRouteName() === 'contact.index';
                    $contactSettings = $isContactPage ? \App\Models\ContactPageSettings::getInstance() : null;
                @endphp

                @if($isContactPage && $contactSettings && $contactSettings->hasGoogleMap())
                    {{-- Map Section --}}
                    <div style="background-color: var(--dn-card-bg); border: 1px solid var(--dn-border); border-radius: 0.5rem; overflow: hidden; height: 350px; position: relative;">
                        <div id="map-container" style="width: 100%; height: 100%;">
                            {!! $contactSettings->getGoogleMapHtml() !!}
                        </div>
                    </div>
                @else
                    {{-- Default CTA Box --}}
                    <div style="background-color: var(--dn-card-bg); border: 1px solid var(--dn-border); border-radius: 0.5rem; padding: 2.5rem; text-align: center;">
                        <i class="fas fa-rocket" style="font-size: 3rem; color: var(--dn-gold); margin-bottom: 1.5rem;"></i>
                        <h4 style="color: var(--dn-gold); font-family: 'Playfair Display'; margin-bottom: 1rem;">Have a Project in Mind?</h4>
                        <p style="color: var(--dn-text-muted); margin-bottom: 2rem;">
                            Let's discuss your requirements and create an action plan.
                        </p>
                        <a href="{{ route('contact.index') }}#contact-pane" class="btn btn-gold btn-lg" style="width: 100%;">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                        <p style="color: var(--dn-text-muted); font-size: 0.9rem; margin-top: 1.5rem;">
                            <i class="fas fa-clock me-2"></i>We typically respond within 24 hours
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    {{-- Map styling for embedded iframe --}}
    #map-container iframe {
        width: 100% !important;
        height: 100% !important;
        border: none !important;
    }
</style>
