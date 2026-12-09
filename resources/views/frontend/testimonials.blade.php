@extends('layouts.app')

@section('title', 'Testimonials')

@push('styles')
<style>
    .testimonials-hero {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: #e8dcc8;
        padding: 60px 20px;
        text-align: center;
        position: relative;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .testimonials-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(10, 10, 10, 0.75);
        z-index: 1;
    }

    .testimonials-hero-content {
        position: relative;
        z-index: 2;
    }

    .testimonials-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: #C9A96E;
        margin-bottom: 1rem;
    }

    .testimonials-container {
        padding: 80px 20px;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .testimonial-card {
        background: rgba(201, 169, 110, 0.08);
        border: 1px solid rgba(201, 169, 110, 0.3);
        border-radius: 0.5rem;
        padding: 2rem;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        text-align: center;
    }

    .testimonial-card:hover {
        border-color: #C9A96E;
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(201, 169, 110, 0.2);
    }

    .testimonial-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #C9A96E;
        margin: 0 auto 1rem;
    }

    .testimonial-stars {
        color: #C9A96E;
        font-size: 1.3rem;
        letter-spacing: 0.2rem;
        margin-bottom: 1rem;
    }

    .testimonial-review {
        color: #b8a898;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        flex: 1;
        font-style: italic;
    }

    .testimonial-review::before {
        content: '"';
        color: #C9A96E;
        font-size: 2rem;
        opacity: 0.3;
    }

    .testimonial-review::after {
        content: '"';
        color: #C9A96E;
        font-size: 2rem;
        opacity: 0.3;
    }

    .testimonial-name {
        color: #e8dcc8;
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 0.3rem;
    }

    .testimonial-position {
        color: #C9A96E;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .no-testimonials {
        text-align: center;
        padding: 3rem;
        color: var(--dn-text-muted);
    }

    .no-testimonials i {
        font-size: 3rem;
        color: #C9A96E;
        margin-bottom: 1rem;
        display: block;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .testimonials-hero h1 {
            font-size: 1.8rem;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

{{-- Hero Section --}}
<div class="testimonials-hero">
    <div class="testimonials-hero-content">
        <div class="container">
            <h1>What Our Clients Say</h1>
            <p style="font-size: 1.1rem; color: #b8a898; max-width: 600px; margin: 0 auto;">
                Real feedback from our valued clients and partners
            </p>
        </div>
    </div>
</div>

{{-- Testimonials Section --}}
<div class="testimonials-container">
    <div class="container">
        @if($testimonials->count() > 0)
            <div class="testimonials-grid">
                @foreach($testimonials as $testimonial)
                <div class="testimonial-card">
                    @if($testimonial->image)
                    <img loading="lazy" src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->customer_name }}" width="80" height="80" class="testimonial-avatar">
                    @else
                    <div class="testimonial-avatar" style="background: rgba(201,169,110,0.1); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 2rem; color: #C9A96E; opacity: 0.5;"></i>
                    </div>
                    @endif

                    <div class="testimonial-stars">{{ $testimonial->getStarRating() }}</div>

                    <p class="testimonial-review">
                        {{ Str::limit($testimonial->review, 150) }}
                    </p>

                    <div style="border-top: 1px solid rgba(201, 169, 110, 0.2); padding-top: 1rem;">
                        <div class="testimonial-name">{{ $testimonial->customer_name }}</div>
                        <div class="testimonial-position">{{ $testimonial->getPositionDisplay() }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="no-testimonials">
                <i class="fas fa-inbox"></i>
                <h3>No Testimonials Available</h3>
                <p>Testimonials will be available soon.</p>
            </div>
        @endif
    </div>
</div>

@endsection
