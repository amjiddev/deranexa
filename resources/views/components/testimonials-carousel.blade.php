@props(['limit' => 6])

@php
    $testimonials = \App\Models\Testimonial::active()
        ->ordered()
        ->limit($limit)
        ->get();
@endphp

@if($testimonials->count() > 0)
<section class="testimonials-section" style="padding: 80px 20px; background: linear-gradient(135deg, rgba(10,10,10,0.5) 0%, rgba(26,26,26,0.5) 100%); background-color: var(--dn-dark);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--dn-gold); margin-bottom: 1rem;">
                What Our Clients Say
            </h2>
            <p style="color: var(--dn-text-muted); max-width: 600px; margin: 0 auto;">
                Real feedback from our valued clients and partners
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
            @foreach($testimonials as $testimonial)
            <div class="testimonial-card" style="background: var(--dn-card-bg); border: 1px solid var(--dn-border); border-radius: 0.5rem; padding: 2rem; transition: all 0.3s ease; text-align: center;"
                onmouseover="this.style.borderColor='var(--dn-gold)'; this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(201, 169, 110, 0.2)';"
                onmouseout="this.style.borderColor='var(--dn-border)'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">

                @if($testimonial->image)
                <img loading="lazy" src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->customer_name }}"
                    style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--dn-gold); margin: 0 auto 1rem;">
                @else
                <div style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--dn-gold); margin: 0 auto 1rem; background: rgba(201,169,110,0.1); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user" style="font-size: 2rem; color: var(--dn-gold); opacity: 0.5;"></i>
                </div>
                @endif

                <div style="color: var(--dn-gold); font-size: 1.3rem; letter-spacing: 0.2rem; margin-bottom: 1rem;">
                    {{ $testimonial->getStarRating() }}
                </div>

                <p style="color: var(--dn-text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem; font-style: italic;">
                    "{{ Str::limit($testimonial->review, 120) }}"
                </p>

                <div style="border-top: 1px solid var(--dn-border); padding-top: 1rem;">
                    <div style="color: var(--dn-text); font-weight: 600; font-size: 1rem; margin-bottom: 0.3rem;">
                        {{ $testimonial->customer_name }}
                    </div>
                    <div style="color: var(--dn-gold); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">
                        {{ $testimonial->getPositionDisplay() }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('testimonials') }}" class="testimonial-link" style="display: inline-block; color: var(--dn-gold); text-decoration: none; font-weight: 600; padding: 0.75rem 1.5rem; border: 1px solid var(--dn-border); border-radius: 0.3rem; transition: all 0.3s ease;"
                onmouseover="this.style.background='var(--dn-gold)'; this.style.color='var(--dn-dark)';"
                onmouseout="this.style.background='transparent'; this.style.color='var(--dn-gold)';">
                View All Testimonials
            </a>
        </div>
    </div>
</section>
@endif
