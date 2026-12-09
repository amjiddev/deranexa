@extends('layouts.app')

@section('title', 'Premium IT & Business Solutions')
@section('meta_description', 'DeraNexa — Premium IT solutions, digital marketing strategies, and business consulting for forward-thinking enterprises.')

@section('content')

{{-- ── Hero ─────────────────────────────────────────────────── --}}
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge-gold mb-4 d-inline-block fade-in-up">Premium IT & Business Solutions</span>
                <h1 class="hero-title mb-4 fade-in-up delay-1">
                    Elevate Your Business<br>
                    with <span class="highlight text-shimmer">DeraNexa</span>
                </h1>
                <p class="hero-subtitle mb-5 fade-in-up delay-2">
                    We craft cutting-edge IT solutions, results-driven digital marketing
                    campaigns, and strategic consulting services that transform ambitious
                    businesses into industry leaders.
                </p>
                <div class="d-flex flex-wrap gap-3 fade-in-up delay-3">
                    <a href="{{ url('/services') }}" class="btn btn-gold btn-lg">
                        <i class="fas fa-rocket me-2"></i>Explore Services
                    </a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-gold btn-lg">
                        <i class="fas fa-comments me-2"></i>Book Consultation
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block fade-in-up delay-4">
                <div style="position: relative; display: inline-block;">
                    {{-- Abstract gold geometric decoration --}}
                    <div style="
                        width: 380px; height: 380px;
                        border: 1px solid rgba(201,169,110,0.15);
                        border-radius: 50%;
                        display: flex; align-items: center; justify-content: center;
                        position: relative;">
                        <div style="
                            width: 280px; height: 280px;
                            border: 1px solid rgba(201,169,110,0.25);
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            background: radial-gradient(circle, rgba(201,169,110,0.06) 0%, transparent 70%);">
                            <div style="text-align: center;">
                                <i class="fas fa-gem" style="font-size: 4rem; color: var(--dn-gold); display: block; margin-bottom: 1rem;"></i>
                                <div style="font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--dn-gold);">DeraNexa</div>
                                <div style="font-size: 0.75rem; color: var(--dn-text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-top: 0.25rem;">Premium Excellence</div>
                            </div>
                        </div>
                        {{-- Orbiting icons --}}
                        <i class="fas fa-server" style="position:absolute; top:10%; right:5%; font-size:1.4rem; color:var(--dn-gold); opacity:0.6;"></i>
                        <i class="fas fa-chart-line" style="position:absolute; bottom:10%; right:8%; font-size:1.4rem; color:var(--dn-gold); opacity:0.6;"></i>
                        <i class="fas fa-briefcase" style="position:absolute; bottom:12%; left:8%; font-size:1.4rem; color:var(--dn-gold); opacity:0.6;"></i>
                        <i class="fas fa-code" style="position:absolute; top:12%; left:6%; font-size:1.4rem; color:var(--dn-gold); opacity:0.6;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Stats ────────────────────────────────────────────────── --}}
<section class="py-5" style="background-color: var(--dn-black-soft); border-top: 1px solid var(--dn-border); border-bottom: 1px solid var(--dn-border);">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">250+</div>
                    <div class="stat-label">Projects Delivered</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Client Satisfaction</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">12+</div>
                    <div class="stat-label">Years of Excellence</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Expert Team Members</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Services ─────────────────────────────────────────────── --}}
<section class="py-6 py-lg-7" style="padding: 5rem 0;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-gold mb-3 d-inline-block">What We Offer</span>
            <h2 class="section-title-center mx-auto">Our Core Services</h2>
            <p class="section-subtitle mx-auto" style="max-width: 600px;">
                End-to-end solutions tailored to accelerate your growth, modernise operations,
                and position your brand at the forefront of your industry.
            </p>
        </div>

        <div class="row g-4">
            @php
                $services = [
                    ['icon'=>'fa-server',       'title'=>'IT Solutions',        'desc'=>'Infrastructure, cloud architecture, cybersecurity, and managed IT services built for enterprise scale.'],
                    ['icon'=>'fa-chart-line',   'title'=>'Digital Marketing',   'desc'=>'Data-driven SEO, paid media, social strategy, and content marketing that delivers measurable ROI.'],
                    ['icon'=>'fa-briefcase',    'title'=>'Business Consulting',  'desc'=>'Strategic advisory, process optimisation, and market analysis from experienced industry consultants.'],
                    ['icon'=>'fa-code',         'title'=>'Web Development',      'desc'=>'Bespoke web applications, e-commerce platforms, and APIs engineered for performance and scalability.'],
                    ['icon'=>'fa-palette',      'title'=>'Brand Identity',       'desc'=>'Premium brand strategy, visual identity design, and creative direction that commands attention.'],
                    ['icon'=>'fa-shield-alt',   'title'=>'Cybersecurity',        'desc'=>'Comprehensive security audits, penetration testing, and compliance frameworks to protect your assets.'],
                ];
            @endphp

            @foreach ($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="service-card h-100">
                        <i class="fas {{ $service['icon'] }} service-icon"></i>
                        <h5 class="mb-3">{{ $service['title'] }}</h5>
                        <p style="color: var(--dn-text-muted); font-size: 0.9rem; line-height: 1.75;">{{ $service['desc'] }}</p>
                        <a href="{{ url('/services') }}" class="btn btn-outline-gold btn-sm mt-3">
                            Learn More <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Why DeraNexa ─────────────────────────────────────────── --}}
<section class="py-5" style="background-color: var(--dn-black-soft); border-top: 1px solid var(--dn-border); padding: 5rem 0;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="badge-gold mb-3 d-inline-block">Why DeraNexa</span>
                <h2 class="section-title">The DeraNexa<br>Difference</h2>
                <p class="section-subtitle">
                    We combine deep technical expertise with strategic business insight
                    to deliver outcomes that matter, not just deliverables.
                </p>
                <a href="{{ url('/about') }}" class="btn btn-gold">
                    <i class="fas fa-star me-2"></i>Discover Our Story
                </a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @php
                        $pillars = [
                            ['icon'=>'fa-trophy',        'title'=>'Proven Excellence',   'desc'=>'Recognised for consistently delivering premium results across complex, high-stakes projects.'],
                            ['icon'=>'fa-users',         'title'=>'Expert Team',          'desc'=>'A curated team of specialists with deep domain expertise across technology and business.'],
                            ['icon'=>'fa-clock',         'title'=>'Timely Delivery',      'desc'=>'Rigorous project management ensures on-time, within-budget delivery — every time.'],
                            ['icon'=>'fa-handshake',     'title'=>'Trusted Partnerships', 'desc'=>'Long-term relationships built on transparency, integrity, and mutual success.'],
                        ];
                    @endphp
                    @foreach ($pillars as $pillar)
                        <div class="col-sm-6">
                            <div class="card-dn p-4 h-100">
                                <i class="fas {{ $pillar['icon'] }} mb-3" style="font-size: 1.5rem; color: var(--dn-gold);"></i>
                                <h6 style="color: var(--dn-gold); margin-bottom: 0.5rem;">{{ $pillar['title'] }}</h6>
                                <p style="color: var(--dn-text-muted); font-size: 0.875rem; line-height: 1.7; margin: 0;">{{ $pillar['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Testimonials ─────────────────────────────────────────── --}}
<section style="padding: 5rem 0;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-gold mb-3 d-inline-block">Client Voices</span>
            <h2 class="section-title-center mx-auto">What Our Clients Say</h2>
        </div>
        <div class="row g-4">
            @php
                $testimonials = [
                    ['name'=>'Alexandra Chen', 'role'=>'CEO, TechVentures Ltd.', 'text'=>'DeraNexa transformed our digital infrastructure. Their team\'s expertise and dedication is unmatched. Revenue increased by 40% in the first six months.'],
                    ['name'=>'Marcus Williams', 'role'=>'CMO, Global Brands Inc.', 'text'=>'The digital marketing strategy they developed was exceptional. Clear ROI from day one and a team that truly understands the luxury market segment.'],
                    ['name'=>'Sophia Laurent', 'role'=>'Founder, Prestige Consulting', 'text'=>'Working with DeraNexa elevated our brand to an entirely new level. Their attention to detail and commitment to excellence is extraordinary.'],
                ];
            @endphp
            @foreach ($testimonials as $t)
                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <p class="testimonial-text">"{{ $t['text'] }}"</p>
                        <div class="mt-4">
                            <div class="testimonial-author">{{ $t['name'] }}</div>
                            <div class="testimonial-role">{{ $t['role'] }}</div>
                            <div class="mt-2" style="color: var(--dn-gold);">
                                @for ($i = 0; $i < 5; $i++) <i class="fas fa-star" style="font-size: 0.75rem;"></i> @endfor
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── CTA ──────────────────────────────────────────────────── --}}
<section style="padding: 5rem 0; background: linear-gradient(135deg, rgba(201,169,110,0.08) 0%, transparent 60%);">
    <div class="container">
        <div class="card-dn text-center p-5">
            <h2 class="mb-3" style="font-size: clamp(1.8rem, 3vw, 2.5rem);">Ready to Transform Your Business?</h2>
            <p class="mb-4" style="color: var(--dn-text-muted); max-width: 550px; margin-inline: auto; font-size: 1rem; line-height: 1.75;">
                Join over 250 companies that trust DeraNexa to drive their growth.
                Let's build something exceptional together.
            </p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="{{ url('/contact') }}" class="btn btn-gold btn-lg">
                    <i class="fas fa-paper-plane me-2"></i>Start Your Journey
                </a>
                <a href="{{ url('/portfolio') }}" class="btn btn-outline-gold btn-lg">
                    <i class="fas fa-eye me-2"></i>View Our Work
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
