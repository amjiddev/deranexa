<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
        .header { background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%); color: #C9A96E; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .logo-section { margin-bottom: 15px; font-size: 24px; font-weight: bold; }
        .content { background: white; padding: 30px; border-radius: 0 0 8px 8px; }
        .section { margin-bottom: 20px; }
        .highlight { color: #C9A96E; font-weight: bold; }
        .info-box { background: #f5f5f5; padding: 15px; border-left: 4px solid #C9A96E; margin: 15px 0; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
        .social-links { text-align: center; margin-top: 20px; }
        .social-links a { color: #C9A96E; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-section">{{ setting('site_name', 'DeraNexa') }}</div>
            <h2 style="margin: 10px 0; font-size: 20px;">We Received Your Message</h2>
        </div>
        <div class="content">
            <p>Hi <span class="highlight">{{ $contactInquiry->getFullName() }}</span>,</p>
            
            <p>Thank you for contacting us! We have successfully received your inquiry and will review it carefully.</p>

            <div class="info-box">
                <p style="margin: 0;">
                    <strong>Reference:</strong> #{{ $contactInquiry->id }}<br>
                    <strong>Submitted:</strong> {{ $contactInquiry->created_at->format('M d, Y \a\t H:i') }}
                </p>
            </div>

            <div class="section">
                <h3 style="color: #C9A96E; margin-bottom: 12px;">Your Message Summary</h3>
                <div class="info-box">
                    <p style="margin: 0; white-space: pre-wrap;">{{ Str::limit($contactInquiry->message, 300) }}</p>
                </div>
            </div>

            <div class="section">
                <h3 style="color: #C9A96E; margin-bottom: 12px;">What's Next?</h3>
                <p>Our team will review your inquiry and get back to you as soon as possible. We typically respond within <strong>24-48 hours</strong>.</p>
                <p>If your inquiry is urgent, please feel free to call us at <strong>{{ setting('phone', '+1 (555) 123-4567') }}</strong></p>
            </div>

            <div class="section">
                <p><strong>Contact Information We Have On File:</strong></p>
                <ul style="list-style: none; padding: 0;">
                    <li>📧 Email: {{ $contactInquiry->email }}</li>
                    <li>📱 Phone: {{ $contactInquiry->phone ?? 'Not provided' }}</li>
                    <li>🏢 Company: {{ $contactInquiry->company ?? 'Not provided' }}</li>
                </ul>
            </div>

            <div style="background: #f0f0f0; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <p style="margin: 0; font-size: 13px; color: #666;">
                    <strong>Please don't reply to this email.</strong> If you need to add more information or have questions, please visit our website or call us directly.
                </p>
            </div>
        </div>
        <div class="footer">
            <p>{{ setting('site_name', 'DeraNexa') }} • {{ setting('email', 'info@example.com') }}</p>
        </div>
    </div>
</body>
</html>
