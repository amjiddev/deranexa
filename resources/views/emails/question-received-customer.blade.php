<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); padding: 2rem; border-radius: 0.5rem; color: #e8dcc8;">
    <div style="border-bottom: 2px solid #C9A96E; padding-bottom: 1rem; margin-bottom: 2rem;">
        <h2 style="margin: 0; color: #C9A96E; font-family: 'Playfair Display', serif;">{{ $siteName }}</h2>
    </div>

    <div style="margin-bottom: 2rem;">
        <h3 style="color: #C9A96E; font-family: 'Playfair Display', serif;">Thank You for Your Question!</h3>
        
        <p style="color: #b8a898; line-height: 1.6; margin-bottom: 1rem;">
            Hi {{ $name }},
        </p>

        <p style="color: #b8a898; line-height: 1.6; margin-bottom: 1.5rem;">
            We've received your question and appreciate you reaching out to us. Our team is reviewing your inquiry and will get back to you as soon as possible with a helpful response.
        </p>

        <div style="background-color: rgba(201, 169, 110, 0.1); border-left: 4px solid #C9A96E; padding: 1.5rem; margin-bottom: 2rem; border-radius: 0.25rem;">
            <p style="color: #C9A96E; font-weight: 600; margin: 0 0 0.5rem 0; text-transform: uppercase; font-size: 0.85rem;">Your Question:</p>
            <p style="color: #b8a898; margin: 0; line-height: 1.6; font-style: italic;">
                {{ $question }}
            </p>
        </div>

        <p style="color: #b8a898; line-height: 1.6; margin-bottom: 1rem;">
            <strong style="color: #e8dcc8;">What's Next?</strong><br>
            We typically respond to all inquiries within 24 hours. If it takes longer, please don't hesitate to reach out to us again.
        </p>

        <p style="color: #b8a898; line-height: 1.6;">
            Thank you for choosing {{ $siteName }}!
        </p>
    </div>

    <div style="border-top: 1px solid rgba(201, 169, 110, 0.2); padding-top: 1.5rem; text-align: center;">
        <p style="color: #b8a898; font-size: 0.85rem; margin: 0;">
            &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
        </p>
    </div>
</div>
