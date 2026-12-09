{{-- Premium Cookie Consent Modal with Glassmorphism Design --}}
<div 
    x-data="premiumCookieConsent()"
    x-cloak
    @keydown.escape.window="show && !showSettings ? close() : null"
>
    {{-- Cookie Consent Banner --}}
    <div 
        x-show="show"
        x-transition
        class="cookie-consent-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="cookie-modal-title"
    >
        <div class="cookie-consent-container">
            {{-- Header --}}
            <div class="cookie-consent-header">
                <div class="cookie-consent-title-wrapper">
                    <i class="fas fa-cookie-bite cookie-consent-icon"></i>
                    <h2 id="cookie-modal-title" class="cookie-consent-title">Cookie Preferences</h2>
                </div>
                <p class="cookie-consent-description">
                    We use cookies to enhance your browsing experience, serve personalized content, and analyze our traffic. 
                    By clicking "Accept All", you consent to our use of cookies.
                    <a href="{{ route('legal.privacy-policy') }}" target="_blank" class="cookie-consent-link">
                        Read Privacy Policy
                    </a>
                </p>
            </div>

            {{-- Cookie Categories --}}
            <div class="cookie-categories" :class="{ 'expanded': showSettings }">
                {{-- Essential Cookies --}}
                <div class="cookie-category-card">
                    <div class="cookie-category-header">
                        <i class="fas fa-shield-alt cookie-category-icon"></i>
                        <div class="cookie-category-info">
                            <h3 class="cookie-category-title">Essential Cookies</h3>
                            <p class="cookie-category-desc">Required for site functionality and security</p>
                        </div>
                        <div class="cookie-toggle disabled" aria-label="Always enabled">
                            <span class="cookie-toggle-label">Always On</span>
                        </div>
                    </div>
                </div>

                {{-- Analytics Cookies --}}
                <div class="cookie-category-card" x-show="showSettings">
                    <div class="cookie-category-header">
                        <i class="fas fa-chart-line cookie-category-icon"></i>
                        <div class="cookie-category-info">
                            <h3 class="cookie-category-title">Analytics Cookies</h3>
                            <p class="cookie-category-desc">Help us understand how visitors use our website</p>
                        </div>
                        <label class="cookie-toggle">
                            <input 
                                type="checkbox" 
                                x-model="preferences.analytics"
                                class="cookie-toggle-input"
                            >
                            <span class="cookie-toggle-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- Marketing Cookies --}}
                <div class="cookie-category-card" x-show="showSettings">
                    <div class="cookie-category-header">
                        <i class="fas fa-bullhorn cookie-category-icon"></i>
                        <div class="cookie-category-info">
                            <h3 class="cookie-category-title">Marketing Cookies</h3>
                            <p class="cookie-category-desc">Used to deliver personalized advertisements</p>
                        </div>
                        <label class="cookie-toggle">
                            <input 
                                type="checkbox" 
                                x-model="preferences.marketing"
                                class="cookie-toggle-input"
                            >
                            <span class="cookie-toggle-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- Preference Cookies --}}
                <div class="cookie-category-card" x-show="showSettings">
                    <div class="cookie-category-header">
                        <i class="fas fa-cog cookie-category-icon"></i>
                        <div class="cookie-category-info">
                            <h3 class="cookie-category-title">Preference Cookies</h3>
                            <p class="cookie-category-desc">Remember your settings and preferences</p>
                        </div>
                        <label class="cookie-toggle">
                            <input 
                                type="checkbox" 
                                x-model="preferences.preference"
                                class="cookie-toggle-input"
                            >
                            <span class="cookie-toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="cookie-consent-actions">
                <button 
                    @click="toggleSettings()"
                    class="cookie-btn cookie-btn-outline"
                    x-text="showSettings ? 'Hide Settings' : 'Customize'"
                >
                </button>
                
                <div class="cookie-btn-group">
                    <button 
                        @click="rejectOptional()"
                        class="cookie-btn cookie-btn-secondary"
                        x-show="!showSettings"
                    >
                        Reject Optional
                    </button>
                    
                    <button 
                        @click="saveCustom()"
                        class="cookie-btn cookie-btn-secondary"
                        x-show="showSettings"
                        x-cloak
                    >
                        Save Preferences
                    </button>
                    
                    <button 
                        @click="acceptAll()"
                        class="cookie-btn cookie-btn-primary"
                    >
                        <i class="fas fa-check me-2"></i>Accept All
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.premiumCookieConsent = function () {
        return {
            show: false,
            showSettings: false,
            preferences: {
                essential: true,
                analytics: false,
                marketing: false,
                preference: false
            },

            init() {
                const consent = localStorage.getItem('cookie_consent');
                if (!consent) {
                    setTimeout(() => { this.show = true; }, 300);
                } else {
                    let data;
                    try {
                        data = JSON.parse(consent);
                    } catch (error) {
                        localStorage.removeItem('cookie_consent');
                        setTimeout(() => { this.show = true; }, 300);

                        return;
                    }

                    if (data.analytics || data.accepted === true) {
                        this.loadAnalytics();
                    }
                    if (data.marketing || data.accepted === true) {
                        this.loadMarketing();
                    }
                }
            },

            acceptAll() {
                this.preferences = {
                    essential: true,
                    analytics: true,
                    marketing: true,
                    preference: true
                };
                this.savePreferences(true);
                this.loadAnalytics();
                this.loadMarketing();
                this.close();
            },

            rejectOptional() {
                this.preferences = {
                    essential: true,
                    analytics: false,
                    marketing: false,
                    preference: false
                };
                this.savePreferences(false);
                this.close();
            },

            saveCustom() {
                this.savePreferences(false);
                if (this.preferences.analytics) {
                    this.loadAnalytics();
                }
                if (this.preferences.marketing) {
                    this.loadMarketing();
                }
                this.close();
            },

            savePreferences(accepted) {
                const data = {
                    ...this.preferences,
                    accepted: accepted,
                    timestamp: new Date().toISOString()
                };
                localStorage.setItem('cookie_consent', JSON.stringify(data));

                const maxAge = 365 * 24 * 60 * 60;
                const status = accepted ? 'accepted' : (this.preferences.analytics || this.preferences.marketing ? 'customized' : 'rejected');
                document.cookie = 'cookie_consent=' + status + ';path=/;max-age=' + maxAge + ';secure;samesite=Strict';
            },

            loadAnalytics() {
                const gaId = {{ \Illuminate\Support\Js::from(setting('google_analytics_id', config('services.google_analytics.id', ''))) }};
                const clarityId = {{ \Illuminate\Support\Js::from(setting('clarity_project_id', '')) }};
                if (gaId && /^[A-Za-z0-9_-]+$/.test(gaId) && !window.__googleAnalyticsLoaded) {
                    window.__googleAnalyticsLoaded = true;
                    const script = document.createElement('script');
                    script.async = true;
                    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + gaId;
                    document.head.appendChild(script);

                    window.dataLayer = window.dataLayer || [];
                    function gtag(){dataLayer.push(arguments);}
                    gtag('js', new Date());
                    gtag('config', gaId);
                }

                if (clarityId && /^[A-Za-z0-9_-]+$/.test(clarityId) && !window.__clarityLoaded) {
                    window.__clarityLoaded = true;
                    window.clarity = window.clarity || function() {
                        (window.clarity.q = window.clarity.q || []).push(arguments);
                    };
                    const script = document.createElement('script');
                    script.async = true;
                    script.src = 'https://www.clarity.ms/tag/' + clarityId;
                    document.head.appendChild(script);
                }
            },

            loadMarketing() {
                const ads = Array.from(document.querySelectorAll('[data-adsense-ad]'));
                const validAds = ads.filter(ad =>
                    /^ca-pub-[0-9]{16}$/.test(ad.dataset.adClient || '') &&
                    /^(?!0+$)[0-9]{10,16}$/.test(ad.dataset.adSlot || '')
                );
                if (!validAds.length) return;

                const initializeAds = () => {
                    validAds.forEach(ad => {
                        if (ad.dataset.adLoaded) return;
                        const ins = document.createElement('ins');
                        ins.className = 'adsbygoogle';
                        ins.style.cssText = 'display:inline-block; margin:0;';
                        ins.dataset.adClient = ad.dataset.adClient;
                        ins.dataset.adSlot = ad.dataset.adSlot;
                        ins.dataset.adFormat = 'auto';
                        ins.dataset.fullWidthResponsive = 'true';
                        ad.appendChild(ins);
                        window.adsbygoogle = window.adsbygoogle || [];
                        window.adsbygoogle.push({});
                        ad.dataset.adLoaded = 'true';
                    });
                };

                if (window.__adsenseLoaded) {
                    initializeAds();
                    return;
                }

                if (window.__adsenseScript) {
                    window.__adsenseScript.addEventListener('load', initializeAds, { once: true });
                    return;
                }

                const script = document.createElement('script');
                script.async = true;
                script.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' + validAds[0].dataset.adClient;
                script.crossOrigin = 'anonymous';
                window.__adsenseScript = script;
                script.addEventListener('load', () => {
                    window.__adsenseLoaded = true;
                    initializeAds();
                }, { once: true });
                script.addEventListener('error', () => {
                    window.__adsenseScript = null;
                    console.error('Failed to load Google AdSense.');
                }, { once: true });
                document.head.appendChild(script);
            },

            close() {
                this.show = false;
                this.showSettings = false;
            },

            toggleSettings() {
                this.showSettings = !this.showSettings;
            }
        };
    };
</script>

<style>
    /* Alpine.js cloak */
    [x-cloak] { display: none !important; }

    /* Fixed consent banner */
    .cookie-consent-modal {
        position: fixed;
        z-index: 1055;
        right: 0;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 1rem;
        transform: translateY(0);
    }

    .cookie-consent-container {
        display: flex;
        align-items: center;
        gap: 1rem;
        max-width: 1040px;
        max-height: min(75vh, 600px);
        overflow-y: auto;
        margin: 0 auto;
        padding: 0.9rem 1.1rem;
        color: #fff;
        background: rgba(27, 27, 27, 0.98);
        border: 1px solid rgba(200, 155, 60, 0.45);
        border-radius: 16px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6);
    }

    /* Header */
    .cookie-consent-header {
        flex: 1 1 300px;
        min-width: 0;
        margin: 0;
    }

    .cookie-consent-title-wrapper {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .cookie-consent-icon {
        font-size: 1.6rem;
        color: #C89B3C;
        filter: drop-shadow(0 0 10px rgba(200, 155, 60, 0.3));
    }

    .cookie-consent-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: #C89B3C;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .cookie-consent-description {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.85rem;
        line-height: 1.45;
        margin: 0;
    }

    .cookie-consent-link {
        color: #C89B3C;
        text-decoration: none;
        border-bottom: 1px solid rgba(200, 155, 60, 0.5);
        transition: all 0.2s ease;
        font-weight: 500;
    }

    .cookie-consent-link:hover {
        color: #E8B84D;
        border-bottom-color: #E8B84D;
    }

    /* Cookie Categories */
    .cookie-categories {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        flex: 1 1 260px;
        max-width: 360px;
        margin: 0;
    }

    .cookie-category-card {
        background: rgba(36, 36, 36, 0.6);
        border: 1px solid rgba(200, 155, 60, 0.15);
        border-radius: 12px;
        padding: 0.85rem;
        transition: all 0.3s ease;
    }

    .cookie-category-card:hover {
        background: rgba(36, 36, 36, 0.8);
        border-color: rgba(200, 155, 60, 0.3);
        transform: translateX(4px);
    }

    .cookie-category-header {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .cookie-category-icon {
        font-size: 1.25rem;
        color: #C89B3C;
        margin-top: 0.25rem;
        flex-shrink: 0;
    }

    .cookie-category-info {
        flex: 1;
    }

    .cookie-category-title {
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        margin: 0 0 0.25rem;
    }

    .cookie-category-desc {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.6);
        margin: 0;
        line-height: 1.4;
    }

    /* iOS-Style Toggle Switch */
    .cookie-toggle {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .cookie-toggle.disabled {
        cursor: not-allowed;
    }

    .cookie-toggle-label {
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.5);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .cookie-toggle-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .cookie-toggle-slider {
        position: relative;
        display: inline-block;
        width: 48px;
        height: 26px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 26px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .cookie-toggle-slider::before {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 22px;
        height: 22px;
        background: #fff;
        border-radius: 50%;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .cookie-toggle-input:checked + .cookie-toggle-slider {
        background: #C89B3C;
    }

    .cookie-toggle-input:checked + .cookie-toggle-slider::before {
        transform: translateX(22px);
    }

    .cookie-toggle-input:focus + .cookie-toggle-slider {
        box-shadow: 0 0 0 3px rgba(200, 155, 60, 0.2);
    }

    /* Action Buttons */
    .cookie-consent-actions {
        display: flex;
        flex: 0 0 auto;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
    }

    .cookie-btn-group {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .cookie-btn {
        padding: 0.7rem 1.1rem;
        border-radius: 10px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        white-space: nowrap;
        position: relative;
        overflow: hidden;
    }

    .cookie-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .cookie-btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .cookie-btn-primary {
        background: linear-gradient(135deg, #C89B3C 0%, #E8B84D 100%);
        color: #1B1B1B;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(200, 155, 60, 0.3);
    }

    .cookie-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(200, 155, 60, 0.4);
    }

    .cookie-btn-primary:active {
        transform: translateY(0);
    }

    .cookie-btn-secondary {
        background: rgba(200, 155, 60, 0.1);
        color: #C89B3C;
        border: 1px solid rgba(200, 155, 60, 0.3);
    }

    .cookie-btn-secondary:hover {
        background: rgba(200, 155, 60, 0.2);
        border-color: #C89B3C;
        transform: translateY(-2px);
    }

    .cookie-btn-outline {
        background: transparent;
        color: rgba(255, 255, 255, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .cookie-btn-outline:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.3);
    }

    /* Custom Scrollbar */
    .cookie-consent-container::-webkit-scrollbar {
        width: 8px;
    }

    .cookie-consent-container::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
    }

    .cookie-consent-container::-webkit-scrollbar-thumb {
        background: rgba(200, 155, 60, 0.3);
        border-radius: 10px;
    }

    .cookie-consent-container::-webkit-scrollbar-thumb:hover {
        background: rgba(200, 155, 60, 0.5);
    }

    /* Small screens: keep the banner readable without covering the whole page. */
    @media (max-width: 768px) {
        .cookie-consent-modal {
            padding: 0.5rem;
        }

        .cookie-consent-container {
            display: block;
            padding: 1rem;
        }

        .cookie-consent-header {
            margin-bottom: 1rem;
        }

        .cookie-categories {
            max-width: none;
            margin-bottom: 1rem;
        }

        .cookie-consent-title {
            font-size: 1.5rem;
        }

        .cookie-consent-actions {
            justify-content: space-between;
        }

        .cookie-btn-group {
            width: 100%;
            flex-direction: column;
        }

        .cookie-btn {
            width: 100%;
            padding: 1rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .cookie-consent-container {
            padding: 0.9rem;
        }

        .cookie-consent-title {
            font-size: 1.25rem;
        }

        .cookie-consent-description {
            font-size: 0.875rem;
        }

        .cookie-category-card {
            padding: 1rem;
        }

        .cookie-category-title {
            font-size: 0.9rem;
        }

        .cookie-category-desc {
            font-size: 0.8rem;
        }
    }
</style>
