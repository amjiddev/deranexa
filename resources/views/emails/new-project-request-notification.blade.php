<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #C9A96E 0%, #8B7355 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .footer { background: #333; color: white; padding: 15px; text-align: center; font-size: 12px; border-radius: 0 0 8px 8px; }
        .section { margin: 15px 0; }
        .section-title { color: #C9A96E; font-weight: bold; margin-bottom: 10px; font-size: 14px; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .detail-label { font-weight: bold; color: #666; width: 40%; }
        .detail-value { color: #333; text-align: right; }
        .cta-button { display: inline-block; background: #C9A96E; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 15px; }
        .badge { display: inline-block; background: #3b82f6; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 New Project Request Received</h1>
        </div>
        
        <div class="content">
            <p>Hello Admin,</p>
            
            <p>A new project request has been submitted to your DeraNexa platform. Here are the details:</p>
            
            <div class="section">
                <div class="section-title">👤 Client Information</div>
                
                <div class="detail-row">
                    <span class="detail-label">Contact Person:</span>
                    <span class="detail-value">{{ $projectRequest->contact_person ?? $projectRequest->name }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">{{ $projectRequest->email }}</span>
                </div>
                
                @if($projectRequest->phone)
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">{{ $projectRequest->phone }}</span>
                </div>
                @endif
                
                @if($projectRequest->company)
                <div class="detail-row" style="border-bottom: none;">
                    <span class="detail-label">Company:</span>
                    <span class="detail-value">{{ $projectRequest->company }}</span>
                </div>
                @endif
            </div>
            
            <div class="section">
                <div class="section-title">💼 Project Information</div>
                
                <div class="detail-row">
                    <span class="detail-label">Project Type:</span>
                    <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $projectRequest->project_type ?? 'N/A')) }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Budget Range:</span>
                    <span class="detail-value">
                        @php
                            $budgets = [
                                'low' => '$5K-$10K',
                                'medium' => '$10K-$50K',
                                'high' => '$50K+',
                            ];
                        @endphp
                        {{ $budgets[$projectRequest->budget_range] ?? $projectRequest->budget_range }}
                    </span>
                </div>
                
                @if($projectRequest->timeline)
                <div class="detail-row" style="border-bottom: none;">
                    <span class="detail-label">Timeline:</span>
                    <span class="detail-value">
                        @php
                            $timelines = [
                                'urgent' => 'Urgent (ASAP)',
                                '1_month' => '1 Month',
                                '3_months' => '2-3 Months',
                                'flexible' => 'Flexible',
                            ];
                        @endphp
                        {{ $timelines[$projectRequest->timeline] ?? $projectRequest->timeline }}
                    </span>
                </div>
                @endif
            </div>
            
            <div class="section">
                <div class="section-title">📝 Project Description</div>
                <p style="background: white; padding: 12px; border-left: 4px solid #C9A96E; margin: 10px 0;">
                    {{ $projectRequest->project_description }}
                </p>
            </div>
            
            <div class="section">
                <div class="section-title">📌 Submission Info</div>
                <div class="detail-row" style="border-bottom: none;">
                    <span class="detail-label">Submitted:</span>
                    <span class="detail-value">{{ $projectRequest->created_at->format('M d, Y at H:i') }}</span>
                </div>
            </div>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="{{ route('admin.inquiries.project.show', $projectRequest) }}" class="cta-button">View in Admin Panel</a>
            </p>
            
            <div class="section">
                <p><strong>Required Action:</strong></p>
                <p>Please review this project request and respond to the client as soon as possible with a quote and timeline.</p>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">© {{ date('Y') }} DeraNexa. All rights reserved.</p>
            <p style="margin: 5px 0 0 0; font-size: 11px;">This is an automated notification from your DeraNexa admin system.</p>
        </div>
    </div>
</body>
</html>
