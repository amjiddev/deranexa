<div>
@php
    $settings = $settings ?? \App\Models\LandingPageSettings::getInstance();
    $testimonialsTitle = $settings->testimonials_section_title ?: 'What Our Clients Say';
    $testimonialsDescription = $settings->testimonials_section_description ?: 'Real feedback from satisfied partners';
@endphp

@if($totalTestimonials > 0)
<section class="testimonials-section">
    <div class="container testimonials-container">
        <!-- Section Header -->
        <div class="carousel-header">
            <h2 class="section-title">{{ $testimonialsTitle }}</h2>
            <p class="section-description">{{ $testimonialsDescription }}</p>
        </div>

        <!-- Carousel Container -->
        <div class="carousel-container">
            <!-- Left Navigation Arrow -->
            <button class="carousel-nav carousel-prev" id="carouselPrev" aria-label="Previous testimonial">
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- Carousel Viewport (shows 4 items) -->
            <div class="carousel-viewport">
                <!-- Carousel Track (infinite loop) -->
                <div class="carousel-track" id="carouselTrack">
                    @php
                        // Create infinite loop by duplicating items at the end
                        $itemsToShow = 4;
                        $loopedTestimonials = [];
                        
                        // Add all original testimonials
                        foreach($testimonials as $testimonial) {
                            $loopedTestimonials[] = $testimonial;
                        }
                        
                        // Add duplicate items at the end for seamless loop
                        for($i = 0; $i < $itemsToShow; $i++) {
                            if(isset($testimonials[$i])) {
                                $loopedTestimonials[] = $testimonials[$i];
                            }
                        }
                    @endphp

                    @foreach($loopedTestimonials as $index => $testimonial)
                    <div class="testimonial-card" data-index="{{ $index }}">
                        <!-- Quote Mark -->
                        <div class="quote-mark">
                            <i class="fas fa-quote-left"></i>
                        </div>

                        <!-- Rating Stars -->
                        @if($testimonial->rating)
                            <div class="rating-stars">
                                @for($i = 0; $i < $testimonial->rating; $i++)
                                    <i class="fas fa-star"></i>
                                @endfor
                                @for($i = $testimonial->rating; $i < 5; $i++)
                                    <i class="far fa-star"></i>
                                @endfor
                            </div>
                        @endif

                        <!-- Review Text -->
                        <p class="testimonial-text">{{ Str::limit($testimonial->review, 120) }}</p>

                        <!-- Profile Section -->
                        <div class="profile-section">
                            <!-- Profile Image -->
                            @if($testimonial->image)
                                <img loading="lazy" src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->customer_name }}" class="profile-image">
                            @else
                                <div class="profile-image placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif

                            <!-- Profile Info -->
                            <div class="profile-info">
                                <div class="profile-name">{{ strtoupper($testimonial->customer_name) }}</div>
                                @if($testimonial->getPositionDisplay() ?? false)
                                    <div class="profile-position">{{ $testimonial->getPositionDisplay() }}</div>
                                @elseif($testimonial->company ?? false)
                                    <div class="profile-position">{{ $testimonial->company }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Navigation Arrow -->
            <button class="carousel-nav carousel-next" id="carouselNext" aria-label="Next testimonial">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Navigation Dots -->
        <div class="carousel-dots-wrapper">
            <div class="carousel-dots" id="carouselDots">
                @for($i = 0; $i < $totalTestimonials; $i++)
                    <button class="dot @if($i === 0) active @endif" data-slide="{{ $i }}" aria-label="Go to testimonial {{ $i + 1 }}"></button>
                @endfor
            </div>
        </div>
    </div>
</section>
@endif

</div>

@push('styles')
<style>
    /* Testimonials Section */
    .testimonials-section {
        background: var(--dn-dark);
        padding: 80px 20px;
        position: relative;
        overflow: hidden;
    }

    .testimonials-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Section Header */
    .carousel-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        color: var(--dn-gold);
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        letter-spacing: 0.5px;
    }

    .section-description {
        color: var(--dn-text-muted);
        font-size: 1.1rem;
        margin: 0;
        line-height: 1.6;
    }

    /* Carousel Container */
    .carousel-container {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    /* Carousel Viewport (shows 4 items) */
    .carousel-viewport {
        flex: 1;
        overflow: hidden;
        border-radius: 12px;
        min-width: 0;
    }

    /* Carousel Track (infinite) */
    .carousel-track {
        display: flex;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Testimonial Card */
    .testimonial-card {
        box-sizing: border-box;
        flex: 0 0 calc(25% - 1.5rem);
        min-width: 0;
        background: rgba(201, 169, 110, 0.08);
        border: 2px solid rgba(201, 169, 110, 0.3);
        border-radius: 16px;
        padding: 2rem;
        margin-right: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 380px;
    }

    .testimonial-card:hover {
        border-color: var(--dn-gold);
        box-shadow: 0 15px 40px rgba(201, 169, 110, 0.2);
        transform: translateY(-5px);
        background: rgba(201, 169, 110, 0.12);
    }

    /* Quote Mark */
    .quote-mark {
        font-size: 2.5rem;
        color: rgba(201, 169, 110, 0.3);
        margin-bottom: 0.5rem;
        height: 40px;
    }

    /* Rating Stars */
    .rating-stars {
        color: var(--dn-gold);
        font-size: 0.95rem;
        letter-spacing: 0.4rem;
        margin-bottom: 1rem;
        min-height: 20px;
    }

    /* Testimonial Text */
    .testimonial-text {
        color: var(--dn-text);
        font-size: 0.9rem;
        font-style: italic;
        line-height: 1.6;
        margin: 0 0 1.5rem;
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Profile Section */
    .profile-section {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-top: 1px solid rgba(201, 169, 110, 0.2);
        padding-top: 1rem;
        margin-top: auto;
    }

    /* Profile Image */
    .profile-image {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--dn-gold);
        overflow: hidden;
        border: 2px solid rgba(201, 169, 110, 0.5);
        flex-shrink: 0;
        object-fit: cover;
    }

    .profile-image.placeholder {
        background: rgba(201, 169, 110, 0.1);
        color: var(--dn-gold);
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Profile Info */
    .profile-info {
        flex: 1;
        text-align: left;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    /* Profile Name */
    .profile-name {
        font-weight: 700;
        color: var(--dn-gold);
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 0.2rem;
    }

    /* Profile Position */
    .profile-position {
        font-size: 0.7rem;
        color: var(--dn-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        line-height: 1.3;
    }

    /* Navigation Arrows */
    .carousel-nav {
        background: rgba(201, 169, 110, 0.15);
        color: var(--dn-gold);
        border: 2px solid rgba(201, 169, 110, 0.3);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.2rem;
        flex-shrink: 0;
        z-index: 5;
    }

    .carousel-nav:hover {
        background: rgba(201, 169, 110, 0.25);
        border-color: var(--dn-gold);
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(201, 169, 110, 0.2);
    }

    .carousel-nav:active {
        transform: scale(0.95);
    }

    /* Dots Wrapper */
    .carousel-dots-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    /* Carousel Dots */
    .carousel-dots {
        display: flex;
        gap: 0.75rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(201, 169, 110, 0.2);
        border: 2px solid rgba(201, 169, 110, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0;
    }

    .dot.active {
        background: var(--dn-gold);
        border-color: var(--dn-gold);
        width: 14px;
        height: 14px;
    }

    .dot:hover {
        background: rgba(201, 169, 110, 0.4);
    }

    /* Responsive: Tablet (2 columns) */
    @media (max-width: 1024px) {
        .testimonial-card {
            flex: 0 0 calc(50% - 1rem);
            min-width: 0;
            margin-right: 1rem;
            padding: 1.5rem;
            min-height: 320px;
        }

        .carousel-container {
            gap: 1.5rem;
        }

        .section-title {
            font-size: 2rem;
        }
    }

    /* Responsive: Mobile (1 column) */
    @media (max-width: 768px) {
        .testimonials-section {
            padding: 60px 15px;
        }

        .carousel-header {
            margin-bottom: 2.5rem;
        }

        .section-title {
            font-size: 1.8rem;
            margin-bottom: 0.75rem;
        }

        .section-description {
            font-size: 1rem;
        }

        .carousel-container {
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .testimonial-card {
            flex: 0 0 100%;
            min-width: 0;
            margin-right: 0;
            padding: 1.5rem;
            min-height: auto;
        }

        .carousel-nav {
            width: 44px;
            height: 44px;
            font-size: 1rem;
        }

        .profile-section {
            gap: 0.5rem;
            padding-top: 0.75rem;
            margin-top: auto;
        }

        .profile-image {
            width: 45px;
            height: 45px;
            border-width: 1.5px;
        }

        .profile-name {
            font-size: 0.8rem;
        }

        .profile-position {
            font-size: 0.65rem;
        }

        .testimonial-text {
            font-size: 0.85rem;
        }

        .rating-stars {
            font-size: 0.9rem;
        }

        .dot {
            width: 10px;
            height: 10px;
        }

        .dot.active {
            width: 12px;
            height: 12px;
        }
    }

    /* Small Mobile */
    @media (max-width: 480px) {
        .testimonials-section {
            padding: 40px 10px;
        }

        .carousel-header {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .section-description {
            font-size: 0.9rem;
        }

        .carousel-container {
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .testimonial-card {
            padding: 1rem;
            border-radius: 12px;
        }

        .quote-mark {
            font-size: 2rem;
            margin-bottom: 0.25rem;
        }

        .testimonial-text {
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }

        .carousel-nav {
            width: 40px;
            height: 40px;
            font-size: 0.9rem;
        }

        .profile-image {
            width: 40px;
            height: 40px;
        }

        .profile-name {
            font-size: 0.75rem;
        }

        .profile-position {
            font-size: 0.6rem;
        }

        .dot {
            width: 8px;
            height: 8px;
        }

        .dot.active {
            width: 10px;
            height: 10px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Infinite One-by-One Testimonial Carousel
    (function() {
        const track = document.getElementById('carouselTrack');
        const viewport = track?.parentElement;
        const prevBtn = document.getElementById('carouselPrev');
        const nextBtn = document.getElementById('carouselNext');
        const dots = document.querySelectorAll('.carousel-dots .dot');
        const cards = document.querySelectorAll('.testimonial-card');

        if (!track || !viewport || cards.length === 0) return;

        const TOTAL_ORIGINAL_ITEMS = {{ $totalTestimonials }};
        let itemsVisible = 4;
        let cardStep = 25;

        let currentPosition = 0;
        let autoPlayInterval;
        const AUTO_PLAY_DELAY = 5000; // 5 seconds

        function updateLayout() {
            itemsVisible = window.innerWidth <= 768 ? 1 : window.innerWidth <= 1024 ? 2 : 4;
            cardStep = 100 / itemsVisible;

            cards.forEach(card => {
                card.style.width = `calc(${cardStep}% - ${itemsVisible === 1 ? 0 : itemsVisible === 2 ? 1 : 1.5}rem)`;
            });
        }

        // Calculate translate X position
        function getTranslatePosition(position) {
            return -(position * cardStep);
        }

        // Update carousel position
        function updateCarousel() {
            const translateValue = getTranslatePosition(currentPosition);
            track.style.transform = `translateX(${translateValue}%)`;

            // Update active dot (map to original items 1-7)
            const dotIndex = currentPosition % TOTAL_ORIGINAL_ITEMS;
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === dotIndex);
            });

            console.log(` Position: ${currentPosition}, Showing ${itemsVisible} item(s)`);
        }

        // Next slide
        function nextSlide() {
            currentPosition++;

            // Seamless loop: when we reach the end, jump back without animation
            if (currentPosition >= TOTAL_ORIGINAL_ITEMS) {
                // Show duplication without animation
                track.style.transition = 'none';
                currentPosition = 0;
                track.style.transform = `translateX(0%)`;
                
                // Trigger reflow to reset transition
                void track.offsetHeight;
                track.style.transition = 'transform 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            }

            updateCarousel();
            resetAutoPlay();
        }

        // Previous slide
        function prevSlide() {
            currentPosition--;

            // Handle going backwards past position 0
            if (currentPosition < 0) {
                track.style.transition = 'none';
                currentPosition = TOTAL_ORIGINAL_ITEMS - 1;
                track.style.transform = `translateX(${getTranslatePosition(currentPosition)}%)`;
                
                // Trigger reflow
                void track.offsetHeight;
                track.style.transition = 'transform 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            }

            updateCarousel();
            resetAutoPlay();
        }

        // Go to specific testimonial (1-7)
        function goToSlide(slideIndex) {
            currentPosition = slideIndex;
            updateCarousel();
            resetAutoPlay();
        }

        // Auto-play functionality
        function startAutoPlay() {
            autoPlayInterval = setInterval(nextSlide, AUTO_PLAY_DELAY);
        }

        function stopAutoPlay() {
            clearInterval(autoPlayInterval);
        }

        function resetAutoPlay() {
            stopAutoPlay();
            startAutoPlay();
        }

        // Event listeners
        prevBtn?.addEventListener('click', prevSlide);
        nextBtn?.addEventListener('click', nextSlide);

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                const slideIndex = parseInt(dot.getAttribute('data-slide'));
                goToSlide(slideIndex);
            });
        });

        window.addEventListener('resize', () => {
            updateLayout();
            currentPosition = Math.min(currentPosition, Math.max(TOTAL_ORIGINAL_ITEMS - 1, 0));
            updateCarousel();
        });

        // Pause on hover
        viewport?.addEventListener('mouseenter', stopAutoPlay);
        viewport?.addEventListener('mouseleave', startAutoPlay);

        // Initialize
        updateLayout();
        updateCarousel();
        startAutoPlay();

        console.log(` Infinite carousel initialized: ${TOTAL_ORIGINAL_ITEMS} items, showing ${itemsVisible} at a time`);
    })();
</script>
@endpush
