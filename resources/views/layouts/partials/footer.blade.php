<footer class="footer-dn" aria-label="Site footer">
    <div class="container">
        <div class="row g-5">

            {{-- Brand column --}}
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">DeraNexa</div>
                <p class="mb-4" style="font-size: 0.9rem; line-height: 1.8;">
                    A premium platform delivering IT solutions, digital marketing
                    strategies, and business consulting for forward-thinking enterprises.
                </p>
                <div class="social-links">
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>

            {{-- Services --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Services</h6>
                <ul class="footer-links">
                    <li><a href="{{ url('/services/it-solutions') }}">IT Solutions</a></li>
                    <li><a href="{{ url('/services/digital-marketing') }}">Digital Marketing</a></li>
                    <li><a href="{{ url('/services/consulting') }}">Consulting</a></li>
                    <li><a href="{{ url('/services/web-development') }}">Web Development</a></li>
                    <li><a href="{{ url('/services/branding') }}">Branding</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Company</h6>
                <ul class="footer-links">
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/portfolio') }}">Portfolio</a></li>
                    <li><a href="{{ url('/team') }}">Our Team</a></li>
                    <li><a href="{{ url('/careers') }}">Careers</a></li>
                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading">Contact</h6>
                <ul class="footer-links">
                    <li>
                        <i class="fas fa-envelope me-2 text-gold-muted"></i>
                        <a href="mailto:hello@deranexa.com">hello@deranexa.com</a>
                    </li>
                    <li>
                        <i class="fas fa-phone me-2 text-gold-muted"></i>
                        <a href="tel:+1234567890">+1 (234) 567-890</a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt me-2 text-gold-muted"></i>
                        <span style="color: var(--dn-text-muted);">Premium Business District, Suite 100</span>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} DeraNexa. All rights reserved.</span>
            <div class="d-flex gap-3">
                <a href="{{ url('/privacy') }}" style="color: rgba(201,169,110,0.4);">Privacy Policy</a>
                <a href="{{ url('/terms') }}" style="color: rgba(201,169,110,0.4);">Terms of Service</a>
            </div>
        </div>

    </div>
</footer>
