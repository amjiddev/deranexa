<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
        .header { background: #1a1a1a; color: #C9A96E; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: white; padding: 30px; border-radius: 0 0 8px 8px; }
        .section { margin-bottom: 20px; }
        .label { color: #C9A96E; font-weight: bold; }
        .value { margin-bottom: 8px; }
        .message-box { background: #f5f5f5; padding: 15px; border-left: 4px solid #C9A96E; margin: 15px 0; }
        .button { display: inline-block; background: #C9A96E; color: #1a1a1a; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 15px 0; font-weight: bold; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📧 New Contact Inquiry Received</h2>
        </div>
        <div class="content">
            <p>A new contact inquiry has been submitted. Here are the details:</p>
            
            <div class="section">
                <h3 style="color: #C9A96E; margin-bottom: 12px;">Contact Information</h3>
                <div class="value">
                    <span class="label">Name:</span> {{ $contactInquiry->getFullName() }}
                </div>
                <div class="value">
                    <span class="label">Email:</span> <a href="mailto:{{ $contactInquiry->email }}">{{ $contactInquiry->email }}</a>
                </div>
                <div class="value">
                    <span class="label">Phone:</span> {{ $contactInquiry->phone ?? 'Not provided' }}
                </div>
                <div class="value">
                    <span class="label">Company:</span> {{ $contactInquiry->company ?? 'Not provided' }}
                </div>
            </div>

            <div class="section">
                <h3 style="color: #C9A96E; margin-bottom: 12px;">Message</h3>
                <div class="message-box">
                    {{ $contactInquiry->message }}
                </div>
            </div>

            @if($contactInquiry->attachment)
            <div class="section">
                <span class="label">Attachment:</span> {{ basename($contactInquiry->attachment) }}
            </div>
            @endif

            <div class="section">
                <span class="label">Submitted at:</span> {{ $contactInquiry->created_at->format('M d, Y \a\t H:i') }}
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ route('admin.inquiries.contact.show', $contactInquiry->id) }}" class="button">
                    View Inquiry in Dashboard
                </a>
            </div>
        </div>
        <div class="footer">
            <p>DeraNexa Admin Notifications</p>
        </div>
    </div>
</body>
</html>
