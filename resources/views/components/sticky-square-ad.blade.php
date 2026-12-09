@props([
    'adSlot' => env('ADSENSE_AD_SLOT', '6190352794'),
    'adClient' => env('ADSENSE_CLIENT_ID', 'ca-pub-6622968716122106'),
])

{{-- Sticky Square AdSense Ad (Fixed Position) --}}
@if(env('ADSENSE_ENABLED', true))
<div id="stickySquareAd" class="sticky-square-ad">
    {{-- Close Button --}}
    <button type="button" 
            class="sticky-ad-close"
            id="closeStickySqAd"
            title="Hide advertisement"
            onclick="closeStickySquareAd()">
        ×
    </button>

    {{-- Ad Container --}}
    <div class="sticky-ad-content">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="{{ $adClient }}"
             data-ad-slot="{{ $adSlot }}"
             data-ad-format="square"
             data-full-width-responsive="false">
        </ins>
    </div>
</div>

<script>
    // Initialize AdSense
    (adsbygoogle = window.adsbygoogle || []).push({});
    
    // Close sticky square ad
    function closeStickySquareAd() {
        const ad = document.getElementById('stickySquareAd');
        if (ad) {
            ad.style.display = 'none';
            // Store in localStorage for 24 hours
            localStorage.setItem('stickySquareAdClosed', Date.now());
        }
    }
    
    // Check if ad was closed within last 24 hours
    document.addEventListener('DOMContentLoaded', function() {
        const closedTime = localStorage.getItem('stickySquareAdClosed');
        if (closedTime) {
            const elapsed = Date.now() - parseInt(closedTime);
            const oneDay = 24 * 60 * 60 * 1000;
            if (elapsed < oneDay) {
                const ad = document.getElementById('stickySquareAd');
                if (ad) ad.style.display = 'none';
            } else {
                localStorage.removeItem('stickySquareAdClosed');
            }
        }
    });
</script>

<style>
    /* Sticky Square Ad Container */
    .sticky-square-ad {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 300px;
        height: 250px;
        background-color: var(--dn-card-bg);
        border: 1px solid var(--dn-border);
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        padding: 8px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    /* Close Button */
    .sticky-ad-close {
        position: absolute;
        top: 5px;
        right: 8px;
        background: none;
        border: none;
        color: var(--dn-text-muted);
        font-size: 24px;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .sticky-ad-close:hover {
        color: var(--dn-gold);
        transform: scale(1.2);
    }

    /* Ad Content */
    .sticky-ad-content {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sticky-square-ad ins {
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Responsive: Hide on very small screens */
    @media (max-width: 480px) {
        .sticky-square-ad {
            bottom: 10px;
            right: 10px;
            width: 250px;
            height: 250px;
        }
    }

    /* Responsive: Hide on mobile (< 768px) */
    @media (max-width: 768px) {
        .sticky-square-ad {
            display: none !important;
        }
    }

    /* Hide near footer to prevent overlap */
    .sticky-square-ad.hide-on-footer {
        opacity: 0 !important;
        pointer-events: none !important;
    }

    
</style>
@endif
