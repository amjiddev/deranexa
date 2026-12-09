<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class TestEmailController extends Controller
{
    public function testEmail()
    {
        try {
            \Log::info('=== TEST EMAIL START ===');
            \Log::info('MAIL CONFIG', [
                'driver' => env('MAIL_MAILER'),
                'host' => env('MAIL_HOST'),
                'port' => env('MAIL_PORT'),
                'username' => env('MAIL_USERNAME'),
                'scheme' => env('MAIL_SCHEME'),
                'from_address' => env('MAIL_FROM_ADDRESS'),
                'from_name' => env('MAIL_FROM_NAME'),
            ]);

            // Try sending to the configured Gmail account
            $to = env('MAIL_USERNAME', 'test@example.com');
            $subject = 'Test Email from DeraNexa';
            
            \Log::info('Attempting to send test email', [
                'to' => $to,
                'from' => env('MAIL_FROM_ADDRESS'),
            ]);
            
            Mail::raw('This is a test email from DeraNexa system. If you receive this, the email configuration is working correctly!', function ($message) use ($to, $subject) {
                $message->to($to)
                    ->subject($subject)
                    ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            });

            \Log::info('✓ TEST EMAIL SENT SUCCESSFULLY', ['to' => $to]);
            return response()->json([
                'success' => true, 
                'message' => 'Test email sent to: ' . $to . '. Check your inbox (and spam folder). Check Laravel logs for details.',
                'config' => [
                    'driver' => env('MAIL_MAILER'),
                    'host' => env('MAIL_HOST'),
                    'port' => env('MAIL_PORT'),
                    'from' => env('MAIL_FROM_ADDRESS'),
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ TEST EMAIL FAILED', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false, 
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], 500);
        }
    }

    public function checkMailConfig()
    {
        return response()->json([
            'driver' => env('MAIL_MAILER'),
            'host' => env('MAIL_HOST'),
            'port' => env('MAIL_PORT'),
            'username' => env('MAIL_USERNAME'),
            'scheme' => env('MAIL_SCHEME'),
            'from_address' => env('MAIL_FROM_ADDRESS'),
            'from_name' => env('MAIL_FROM_NAME'),
            'status' => 'Mail configuration loaded successfully'
        ]);
    }
}
