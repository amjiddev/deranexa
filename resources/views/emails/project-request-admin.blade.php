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
        .badge { display: inline-block; background: #3b82f6; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .cta-button { display: inline-block; background: #C9A96E; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 New Project Request</h1>
        </div>
        
        <div class="content">
            <p>Hello Admin,</p>
            
            <p>A new project request has been submitted. Please review the details below:</p>
            
            <div class="section">
                <div class="section-title">👤 Client Information</div>
                
                <div class="detail-row">
                    <span class="detail-label">Contact Person:</span>
                    <span class="detail-value">{{ $projectRequest->contact_person ?? $projectRequest->name }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">
                        <a href="mailto:{{ $projectRequest->email }}" style="color: #C9A96E;">{{ $projectRequest->email }}</a>
                    </span>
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
                                'under_5k' => 'Under $5K',
                                '5k_10k' => '$5K-$10K',
                                '10k_25k' => '$10K-$25K',
                                '25k_50k' => '$25K-$50K',
                                '50k_plus' => '$50K+',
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
                                'immediate' => 'Immediate',
                                '2_3_months' => '2-3 Months',
                                '3_6_months' => '3-6 Months',
                            ];
                        @endphp
                        {{ $timelines[$projectRequest->timeline] ?? $projectRequest->timeline }}
                    </span>
                </div>
                @endif
            </div>
            
            <div class="section">
                <div class="section-title">📝 Project Description</div>
                <p style="background: white; padding: 12px; border-left: 4px solid #C9A96E; margin: 10px 0; word-break: break-word;">
                    {{ $projectRequest->project_description }}
                </p>
            </div>
            
            @if($projectRequest->hasAttachment())
            <div class="section">
                <div class="section-title">📎 Attachment</div>
                <p>Attached: <strong>{{ $projectRequest->getAttachmentFileName() }}</strong> ({{ $projectRequest->getAttachmentSizeInMb() }} MB)</p>
            </div>
            @endif
            
            <div class="section" style="text-align: center;">
                <p><strong>Status:</strong> <span class="badge">New Request</span></p>
                <p><strong>Submitted:</strong> {{ $projectRequest->created_at->format('M d, Y \a\t H:i A') }}</p>
            </div>
            
            <div class="section" style="text-align: center;">
                <a href="{{ route('admin.inquiries.project.show', $projectRequest->id) }}" class="cta-button">View in Admin Panel</a>
            </div>
            
            <div class="section">
                <p><strong>Required Action:</strong></p>
                <p>Please review this project request and respond to the client as soon as possible with a quote and timeline estimate.</p>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">© {{ date('Y') }} DeraNexa. All rights reserved.</p>
            <p style="margin: 5px 0 0 0; font-size: 11px;">This is an automated notification from your DeraNexa admin system.</p>
        </div>
    </div>
</body>
</html>
