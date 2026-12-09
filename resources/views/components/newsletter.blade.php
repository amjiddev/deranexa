{{-- Newsletter Subscription Component --}}
<section class="newsletter-section section-padding-lg" style="background-color: var(--dn-card-bg);">
    <div class="container">
        <div class="newsletter-container">
            <div class="row align-items-center g-4">
                {{-- Left Side: Text Content --}}
                <div class="col-lg-6">
                    <div class="newsletter-content">
                        <h2 class="newsletter-title">Subscribe to our Newsletter</h2>
                        <p class="newsletter-description">
                            Get the latest updates, insights, blogs, offers and company news delivered directly to your inbox.
                        </p>
                    </div>
                </div>

                {{-- Right Side: Form --}}
                <div class="col-lg-6">
                    <form id="newsletterForm" class="newsletter-form">
                        @csrf
                        <div class="newsletter-input-group">
                            <input 
                                type="email" 
                                name="email" 
                                id="newsletter-email" 
                                class="newsletter-input" 
                                placeholder="Enter your email address"
                                required
                                maxlength="255">
                            <button type="submit" class="newsletter-button" id="newsletterSubmitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Subscribe
                            </button>
                        </div>
                        <div id="newsletter-message" class="newsletter-message"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ========================
   NEWSLETTER SECTION
   ======================== */
.newsletter-section {
    position: relative;
    overflow: hidden;
}

.newsletter-container {
    border-radius: 30px;
    background: linear-gradient(
        135deg,
        rgba(201, 169, 110, 0.05) 0%,
        rgba(201, 169, 110, 0.02) 100%
    );
    border: 1px solid rgba(201, 169, 110, 0.2);
    padding: 4rem 3rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    position: relative;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

/* Animated gradient background */
.newsletter-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(
        circle,
        rgba(201, 169, 110, 0.08) 0%,
        transparent 70%
    );
    animation: newsletter-pulse 8s ease-in-out infinite;
    pointer-events: none;
    z-index: 0;
}

@keyframes newsletter-pulse {
    0%, 100% {
        transform: translate(0, 0) scale(1);
        opacity: 0.5;
    }
    50% {
        transform: translate(10%, 10%) scale(1.1);
        opacity: 0.8;
    }
}

/* Dark mode adjustments */
[data-bs-theme="dark"] .newsletter-container,
.newsletter-container {
    background: linear-gradient(
        135deg,
        rgba(201, 169, 110, 0.08) 0%,
        rgba(201, 169, 110, 0.03) 100%
    );
    border-color: rgba(201, 169, 110, 0.25);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.newsletter-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--dn-gold);
    margin-bottom: 1rem;
    line-height: 1.2;
}

.newsletter-description {
    font-size: 1.1rem;
    color: var(--dn-text-muted);
    line-height: 1.6;
    margin-bottom: 0;
}

/* ========================
   FORM STYLING
   ======================== */
.newsletter-form {
    position: relative;
    z-index: 1;
}

.newsletter-input-group {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.newsletter-input {
    flex: 1;
    min-width: 250px;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    color: var(--dn-text);
    background-color: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(201, 169, 110, 0.3);
    border-radius: 0.5rem;
    transition: all 0.3s ease;
    font-family: 'Inter', sans-serif;
}

.newsletter-input:focus {
    outline: none;
    border-color: var(--dn-gold);
    background-color: rgba(255, 255, 255, 0.08);
    box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.1);
}

.newsletter-input::placeholder {
    color: var(--dn-text-muted);
}

.newsletter-button:hover {
    background-color: transparent;
    color: var(--dn-gold);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(201, 169, 110, 0.3);
}

.newsletter-button:active {
    transform: translateY(0);
}

.newsletter-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* ========================
   MESSAGE STYLING
   ======================== */
.newsletter-message {
    margin-top: 1rem;
    padding: 0.75rem 1rem;
    border-radius: 0.35rem;
    font-size: 0.95rem;
    display: none;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.newsletter-message.success {
    background-color: rgba(40, 167, 69, 0.1);
    border: 1px solid rgba(40, 167, 69, 0.3);
    color: #28a745;
    display: block;
}

.newsletter-message.error {
    background-color: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    color: #dc3545;
    display: block;
}

/* ========================
   RESPONSIVE DESIGN
   ======================== */

/* Tablet */
@media (max-width: 991px) {
    .newsletter-container {
        padding: 3rem 2rem;
        border-radius: 20px;
    }

    .newsletter-title {
        font-size: 2rem;
        text-align: center;
    }

    .newsletter-description {
        text-align: center;
        margin-bottom: 2rem;
    }

    .newsletter-input-group {
        flex-direction: column;
        gap: 1rem;
    }

    .newsletter-input,
    .newsletter-button {
        width: 100%;
        min-width: auto;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .newsletter-container {
        padding: 2.5rem 1.5rem;
        border-radius: 15px;
    }

    .newsletter-title {
        font-size: 1.75rem;
    }

    .newsletter-description {
        font-size: 1rem;
    }

    .newsletter-input,
    .newsletter-button {
        padding: 0.875rem 1.25rem;
        font-size: 0.95rem;
    }
}

/* Extra small mobile */
@media (max-width: 425px) {
    .newsletter-container {
        padding: 2rem 1.25rem;
    }

    .newsletter-title {
        font-size: 1.5rem;
    }

    .newsletter-description {
        font-size: 0.95rem;
    }

    .newsletter-input,
    .newsletter-button {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const newsletterForm = document.getElementById('newsletterForm');
    const newsletterEmail = document.getElementById('newsletter-email');
    const newsletterMessage = document.getElementById('newsletter-message');
    const newsletterSubmitBtn = document.getElementById('newsletterSubmitBtn');
    let isSubmitting = false;

    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Prevent duplicate submissions
            if (isSubmitting) {
                return;
            }

            // Validate email
            if (!newsletterEmail.value || !newsletterEmail.checkValidity()) {
                showMessage('Please enter a valid email address.', 'error');
                return;
            }

            const originalBtnText = newsletterSubmitBtn.innerHTML;

            try {
                isSubmitting = true;
                newsletterSubmitBtn.disabled = true;
                newsletterSubmitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Subscribing...';

                const formData = new FormData(newsletterForm);

                const response = await fetch('{{ route("newsletter.subscribe") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showMessage(data.message, 'success');
                    newsletterForm.reset();
                } else {
                    showMessage(data.message || 'Subscription failed. Please try again.', 'error');
                }
            } catch (error) {
                console.error('Newsletter subscription error:', error);
                showMessage('An error occurred. Please try again later.', 'error');
            } finally {
                isSubmitting = false;
                newsletterSubmitBtn.disabled = false;
                newsletterSubmitBtn.innerHTML = originalBtnText;
            }
        });
    }

    function showMessage(message, type) {
        newsletterMessage.textContent = message;
        newsletterMessage.className = 'newsletter-message ' + type;
        
        // Auto-hide success messages after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                newsletterMessage.style.display = 'none';
            }, 5000);
        }
    }
});
</script>
