{{-- Cookie Consent Modal Card --}}
<div id="cookieConsentOverlay" class="cookie-consent-overlay" style="display: none;"></div>
<div id="cookieConsentBanner" class="cookie-consent-modal" style="display: none;">
    <div class="cookie-consent-card">
        <!-- Close Button -->
        <button class="cookie-consent-close" id="cookieConsentClose" aria-label="Close cookie banner">
            <i class="fas fa-times"></i>
        </button>

        <!-- Content Section -->
        <div class="cookie-consent-content">
            <div class="cookie-consent-header">
                <i class="fas fa-cookie-bite cookie-consent-icon"></i>
                <h3 class="cookie-consent-title">Cookie Preferences</h3>
            </div>

            <p class="cookie-consent-description">
                We use cookies to enhance your experience on our website. This includes both essential cookies for security and login, 
                as well as optional cookies for analytics and marketing purposes. 
                <a href="{{ route('legal.cookie-policy') }}" class="cookie-consent-link" target="_blank">Learn More</a>
            </p>

            <!-- Cookie Categories Info -->
            <div class="cookie-consent-categories">
                <div class="cookie-category">
                    <div class="cookie-category-header">
                        <i class="fas fa-lock cookie-category-icon"></i>
                        <span class="cookie-category-label">Essential Cookies</span>
                        <span class="cookie-category-badge">Always Active</span>
                    </div>
                    <p class="cookie-category-description">Required for security, login, and site functionality. These cannot be disabled.</p>
                </div>

                <div class="cookie-category">
                    <div class="cookie-category-header">
                        <i class="fas fa-chart-bar cookie-category-icon"></i>
                        <span class="cookie-category-label">Analytics & Marketing</span>
                        <span class="cookie-category-badge">Optional</span>
                    </div>
                    <p class="cookie-category-description">Help us understand how you use our site and improve your experience.</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="cookie-consent-actions">
            <button id="cookieRejectBtn" class="cookie-consent-btn cookie-consent-btn-reject">
                <i class="fas fa-ban me-2"></i>Reject Non-Essential
            </button>
            <button id="cookieAcceptBtn" class="cookie-consent-btn cookie-consent-btn-accept">
                <i class="fas fa-check me-2"></i>Accept All
            </button>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Cookie Consent Overlay */
    .cookie-consent-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9998;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .cookie-consent-overlay.hiding {
        animation: fadeOut 0.3s ease-out forwards;
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }

    /* Cookie Consent Modal */
    .cookie-consent-modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        animation: scaleIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes scaleIn {
        from {
            transform: translate(-50%, -50%) scale(0.9);
            opacity: 0;
        }
        to {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }
    }

    .cookie-consent-modal.hiding {
        animation: scaleOut 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes scaleOut {
        from {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }
        to {
            transform: translate(-50%, -50%) scale(0.9);
            opacity: 0;
        }
    }

    /* Card Container */
    .cookie-consent-card {
        background: var(--dn-dark);
        border: 2px solid var(--dn-gold);
        border-radius: 12px;
        padding: 2.5rem;
        max-width: 600px;
        width: 90vw;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 
                    0 0 40px rgba(201, 169, 110, 0.2);
        position: relative;
    }

    /* Close Button */
    .cookie-consent-close {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: none;
        border: none;
        color: var(--dn-gold);
        font-size: 1.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
        padding: 0.5rem;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .cookie-consent-close:hover {
        background: rgba(201, 169, 110, 0.1);
        transform: rotate(90deg);
    }

    /* Content Section */
    .cookie-consent-content {
        margin-bottom: 2rem;
    }

    .cookie-consent-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .cookie-consent-icon {
        font-size: 2rem;
        color: var(--dn-gold);
    }

    .cookie-consent-title {
        color: var(--dn-gold);
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .cookie-consent-description {
        color: var(--dn-text-muted);
        font-size: 0.95rem;
        line-height: 1.7;
        margin: 0 0 1.5rem;
    }

    .cookie-consent-link {
        color: var(--dn-gold);
        text-decoration: none;
        border-bottom: 2px solid var(--dn-gold);
        transition: all 0.2s ease;
        font-weight: 600;
    }

    .cookie-consent-link:hover {
        color: #e8dcc8;
        border-bottom-color: #e8dcc8;
    }

    /* Cookie Categories */
    .cookie-consent-categories {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: rgba(201, 169, 110, 0.05);
        border: 1px solid rgba(201, 169, 110, 0.2);
        border-radius: 8px;
    }

    .cookie-category {
        padding: 1rem;
    }

    .cookie-category-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .cookie-category-icon {
        font-size: 1.2rem;
        color: var(--dn-gold);
        flex-shrink: 0;
    }

    .cookie-category-label {
        color: var(--dn-text);
        font-weight: 700;
        font-size: 1rem;
    }

    .cookie-category-badge {
        display: inline-block;
        background: rgba(201, 169, 110, 0.2);
        color: var(--dn-gold);
        padding: 0.3rem 0.8rem;
        border-radius: 4px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        margin-left: auto;
    }

    .cookie-category-description {
        color: var(--dn-text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        margin: 0;
    }

    /* Action Buttons */
    .cookie-consent-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .cookie-consent-btn {
        padding: 0.85rem 1.75rem;
        border: 2px solid rgba(201, 169, 110, 0.5);
        border-radius: 6px;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        text-decoration: none;
        min-width: 150px;
        justify-content: center;
    }

    .cookie-consent-btn-reject {
        background: transparent;
        color: var(--dn-gold);
        border-color: var(--dn-gold);
    }

    .cookie-consent-btn-reject:hover {
        background: rgba(201, 169, 110, 0.15);
        border-color: #e8dcc8;
        color: #e8dcc8;
        transform: translateY(-2px);
    }

    .cookie-consent-btn-accept {
        background: var(--dn-gold);
        color: var(--dn-dark);
        border-color: var(--dn-gold);
    }

    .cookie-consent-btn-accept:hover {
        background: #e8dcc8;
        border-color: #e8dcc8;
        box-shadow: 0 8px 24px rgba(201, 169, 110, 0.4);
        transform: translateY(-2px);
    }

    .cookie-consent-btn:active {
        transform: scale(0.98);
    }

    /* Scrollbar styling for modal */
    .cookie-consent-card::-webkit-scrollbar {
        width: 8px;
    }

    .cookie-consent-card::-webkit-scrollbar-track {
        background: rgba(201, 169, 110, 0.1);
        border-radius: 10px;
    }

    .cookie-consent-card::-webkit-scrollbar-thumb {
        background: rgba(201, 169, 110, 0.3);
        border-radius: 10px;
    }

    .cookie-consent-card::-webkit-scrollbar-thumb:hover {
        background: rgba(201, 169, 110, 0.5);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .cookie-consent-card {
            padding: 2rem;
            max-width: 95vw;
            width: 95vw;
        }

        .cookie-consent-icon {
            font-size: 1.5rem;
        }

        .cookie-consent-title {
            font-size: 1.4rem;
        }

        .cookie-consent-description {
            font-size: 0.9rem;
        }

        .cookie-consent-categories {
            padding: 1rem;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .cookie-category {
            padding: 0.75rem;
        }

        .cookie-category-header {
            gap: 0.5rem;
        }

        .cookie-consent-actions {
            gap: 0.75rem;
            justify-content: space-between;
        }

        .cookie-consent-btn {
            flex: 1;
            min-width: auto;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .cookie-consent-card {
            padding: 1.5rem;
            width: 90vw;
            max-height: 90vh;
        }

        .cookie-consent-close {
            top: 1rem;
            right: 1rem;
            width: 36px;
            height: 36px;
            font-size: 1.25rem;
        }

        .cookie-consent-header {
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .cookie-consent-icon {
            font-size: 1.3rem;
        }

        .cookie-consent-title {
            font-size: 1.2rem;
        }

        .cookie-consent-description {
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .cookie-consent-categories {
            padding: 1rem;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .cookie-category {
            padding: 0.5rem;
        }

        .cookie-category-header {
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .cookie-category-icon {
            font-size: 1rem;
        }

        .cookie-category-label {
            font-size: 0.9rem;
        }

        .cookie-category-description {
            font-size: 0.8rem;
        }

        .cookie-consent-actions {
            flex-direction: column;
            gap: 0.75rem;
        }

        .cookie-consent-btn {
            width: 100%;
            padding: 0.7rem 1rem;
            font-size: 0.8rem;
        }
    }

    /* Theme Support */
</style>
@endpush

@push('scripts')
<script>
    /**
     * Cookie Consent Manager
     * Handles user cookie preferences and loading of analytics scripts
     */
    (function() {
        const COOKIE_NAME = 'cookie_consent';
        const COOKIE_EXPIRY_DAYS = 365;
        const GA_ID = '{{ config("services.google_analytics.id", "") }}' || 'G-XXXXXXXXXX';
        const bannerElement = document.getElementById('cookieConsentBanner');
        const overlayElement = document.getElementById('cookieConsentOverlay');
        const acceptBtn = document.getElementById('cookieAcceptBtn');
        const rejectBtn = document.getElementById('cookieRejectBtn');
        const closeBtn = document.getElementById('cookieConsentClose');

        if (!bannerElement || !overlayElement) return; // Exit if elements not found

        /**
         * Get cookie value by name
         */
        function getCookie(name) {
            const nameEQ = name + "=";
            const cookies = document.cookie.split(';');
            for (let i = 0; i < cookies.length; i++) {
                let cookie = cookies[i].trim();
                if (cookie.indexOf(nameEQ) === 0) {
                    return cookie.substring(nameEQ.length);
                }
            }
            return null;
        }

        /**
         * Set cookie with expiry
         */
        function setCookie(name, value, days) {
            const expiryDate = new Date();
            expiryDate.setTime(expiryDate.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = "expires=" + expiryDate.toUTCString();
            const path = "path=/";
            document.cookie = `${name}=${value};${expires};${path};secure;samesite=Strict`;
            console.log(` Cookie set: ${name} = ${value}`);
        }

        /**
         * Load Google Analytics (and other non-essential scripts)
         */
        function loadAnalytics() {
            // Only load if GA ID is configured
            if (!GA_ID || GA_ID === 'G-XXXXXXXXXX') {
                console.log(' Google Analytics ID not configured');
                return;
            }

            // Google Analytics
            const script = document.createElement('script');
            script.async = true;
            script.src = 'https://www.googletagmanager.com/gtag/js?id=' + GA_ID;
            document.head.appendChild(script);

            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', GA_ID);

            console.log(' Analytics scripts loaded with ID: ' + GA_ID);
        }

        /**
         * Hide banner and overlay with animation
         */
        function hideBanner() {
            bannerElement.classList.add('hiding');
            overlayElement.classList.add('hiding');
            setTimeout(() => {
                bannerElement.style.display = 'none';
                overlayElement.style.display = 'none';
            }, 400);
        }

        /**
         * Show banner and overlay
         */
        function showBanner() {
            bannerElement.style.display = 'block';
            overlayElement.style.display = 'block';
            setTimeout(() => {
                bannerElement.classList.remove('hiding');
                overlayElement.classList.remove('hiding');
            }, 10);
        }

        /**
         * Handle Accept All button
         */
        function handleAcceptAll() {
            setCookie(COOKIE_NAME, 'accepted_all', COOKIE_EXPIRY_DAYS);
            loadAnalytics();
            hideBanner();
            console.log(' User accepted all cookies');
        }

        /**
         * Handle Reject Non-Essential button
         */
        function handleRejectNonEssential() {
            setCookie(COOKIE_NAME, 'accepted_essential_only', COOKIE_EXPIRY_DAYS);
            // Don't load analytics
            hideBanner();
            console.log(' User rejected non-essential cookies');
        }

        /**
         * Check if user has already made a choice
         */
        function checkCookieConsent() {
            const consentValue = getCookie(COOKIE_NAME);

            if (!consentValue) {
                // No consent cookie found, show banner
                showBanner();
                console.log(' No consent cookie found, showing banner');
            } else {
                // User has already made a choice
                console.log(` User consent: ${consentValue}`);

                // Load analytics if user accepted all
                if (consentValue === 'accepted_all') {
                    loadAnalytics();
                }

                // Don't show banner again
                bannerElement.style.display = 'none';
                overlayElement.style.display = 'none';
            }
        }

        /**
         * Event Listeners
         */
        acceptBtn?.addEventListener('click', handleAcceptAll);
        rejectBtn?.addEventListener('click', handleRejectNonEssential);
        closeBtn?.addEventListener('click', () => {
            // Clicking close button = implicit rejection
            handleRejectNonEssential();
        });

        /**
         * Prevent closing by clicking on overlay
         */
        overlayElement?.addEventListener('click', (e) => {
            if (e.target === overlayElement) {
                e.preventDefault();
            }
        });

        /**
         * Initialize on page load
         */
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', checkCookieConsent);
        } else {
            checkCookieConsent();
        }

        // Expose functions globally for manual control
        window.cookieConsent = {
            show: showBanner,
            hide: hideBanner,
            acceptAll: handleAcceptAll,
            rejectNonEssential: handleRejectNonEssential,
            getConsent: () => getCookie(COOKIE_NAME),
            clearConsent: () => setCookie(COOKIE_NAME, '', -1)
        };

        console.log(' Cookie Consent Manager initialized');
    })();
</script>
@endpush
