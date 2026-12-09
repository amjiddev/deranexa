{{-- Luxury Footer --}}
<footer style="background-color: var(--dn-card-bg); border-top: 1px solid var(--dn-border); margin-top: 6rem; padding: 4rem 0 0;">
    <div class="container">
        <div class="row g-5 mb-5">

            {{-- Quick Links --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="gold-accent mb-4" style="font-family: 'Playfair Display'; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; ">
                    <i class="fas fa-link me-2"></i>Quick Links
                </h6>
                <ul style="list-style: none; padding: 0; ">
                    <li class="mb-3"><a href="{{ route('home') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">Home</a></li>
                    <li class="mb-3"><a href="{{ route('services') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">Services</a></li>
                    <li class="mb-3"><a href="{{ route('portfolio.index') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">Portfolio</a></li>
                    <li class="mb-3"><a href="{{ route('blog.index') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">Blog</a></li>
                    <li class="mb-3"><a href="{{ route('contact.index') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">Contact</a></li>
                </ul>
            </div>

            {{-- Services Links --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="gold-accent mb-4" style="font-family: 'Playfair Display'; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fas fa-cogs me-2"></i>Services
                </h6>
                <ul style="list-style: none; padding: 0; ">
                    @forelse(\App\Models\Service::limit(5)->get() as $service)
                        <li class="mb-3">
                            <a href="{{ route('service.detail', $service->slug) }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">
                                {{ $service->title }}
                            </a>
                        </li>
                    @empty
                        <li style="color: var(--dn-text-muted);">No services</li>
                    @endforelse
                </ul>
            </div>

            {{-- Legal Links --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="gold-accent mb-4" style="font-family: 'Playfair Display'; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fas fa-file-contract me-2"></i>Legal
                </h6>
                <ul style="list-style: none; padding: 0;">
                    <li class="mb-3">
                        <a href="{{ route('legal.privacy-policy') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">
                            Privacy Policy
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('legal.terms-and-conditions') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">
                            Terms & Conditions
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('legal.disclaimer') }}" style="color: var(--dn-text); text-decoration: none; transition: all 0.3s;">
                            Disclaimer
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Social Links --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="gold-accent mb-4" style="font-family: 'Playfair Display'; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
                    <i class="fas fa-share-alt me-2"></i>Social Links
                </h6>
                <div style="display: flex; gap: 1rem;  flex-wrap: wrap;">
                    @if(setting('social_links.facebook'))
                        <a href="{{ setting('social_links.facebook') }}" target="_blank" rel="noopener noreferrer" class="social-icon" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if(setting('social_links.twitter'))
                        <a href="{{ setting('social_links.twitter') }}" target="_blank" rel="noopener noreferrer" class="social-icon" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                    @endif
                    @if(setting('social_links.linkedin'))
                        <a href="{{ setting('social_links.linkedin') }}" target="_blank" rel="noopener noreferrer" class="social-icon" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    @endif
                    @if(setting('social_links.instagram'))
                        <a href="{{ setting('social_links.instagram') }}" target="_blank" rel="noopener noreferrer" class="social-icon" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 0.35rem;
        background-color: rgba(201, 169, 110, 0.1);
        color: var(--dn-gold);
        transition: all 0.3s ease;
        border: 1px solid rgba(201, 169, 110, 0.2);
    }

    .social-icon:hover {
        background-color: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
        transform: translateY(-5px);
    }

</style>

