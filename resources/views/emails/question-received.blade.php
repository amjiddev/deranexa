<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Question Received</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #C9A96E 0%, #a78b5e 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .content {
            padding: 30px 20px;
            color: #333333;
        }
        .content h2 {
            color: #C9A96E;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 10px;
        }
        .info-section {
            background-color: #f9f9f9;
            border-left: 4px solid #C9A96E;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .info-label {
            font-weight: bold;
            color: #555555;
            margin-bottom: 5px;
        }
        .info-value {
            color: #777777;
            word-break: break-word;
        }
        .question-box {
            background-color: #f0f0f0;
            border: 1px solid #dddddd;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            background-color: #f4f4f4;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888888;
            border-top: 1px solid #dddddd;
        }
        .button {
            display: inline-block;
            background-color: #C9A96E;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 4px;
            margin: 15px 0;
            font-weight: bold;
        }
        .button:hover {
            background-color: #a78b5e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📬 New Question Received</h1>
        </div>

        <div class="content">
            <p>Hello,</p>
            <p>A new question has been submitted to DeraNexa. Here are the details:</p>

            <div class="info-section">
                <div class="info-label">👤 From:</div>
                <div class="info-value">{{ $question->name }}</div>
            </div>

            <div class="info-section">
                <div class="info-label">📧 Email:</div>
                <div class="info-value">
                    <a href="mailto:{{ $question->email }}" style="color: #C9A96E; text-decoration: none;">
                        {{ $question->email }}
                    </a>
                </div>
            </div>

            <div class="info-section">
                <div class="info-label">📝 Question:</div>
                <div class="question-box">{{ $question->question }}</div>
            </div>

            <div class="info-section">
                <div class="info-label">🕐 Submitted At:</div>
                <div class="info-value">{{ $question->created_at->format('M d, Y H:i') }}</div>
            </div>

            <div class="info-section">
                <div class="info-label">📊 Status:</div>
                <div class="info-value">
                    @if($question->status === 'answered')
                        <span style="color: #22c55e; font-weight: bold;">✓ Answered</span>
                    @else
                        <span style="color: #fbbf24; font-weight: bold;">⚠ Unanswered</span>
                    @endif
                </div>
            </div>

            <center>
                <a href="{{ route('admin.inquiries.questions.show', $question->id) }}" class="button">
                    View Question in Admin Panel
                </a>
            </center>

            <p style="margin-top: 30px; color: #999999; font-size: 14px;">
                This is an automated email. Please don't reply to this email. To respond to the question, please visit your admin panel.
            </p>
        </div>

        <div class="footer">
            <p>
                &copy; {{ date('Y') }} <strong>DeraNexa</strong>. All rights reserved.<br>
                <a href="{{ route('home') }}" style="color: #C9A96E; text-decoration: none;">Visit our website</a>
            </p>
        </div>
    </div>
</body>
</html>
