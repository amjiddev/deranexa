<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    /**
     * Build the mail message — branded for DeraNexa.
     */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Verify Your DeraNexa Email Address')
            ->greeting('Welcome to DeraNexa!')
            ->line('Thank you for creating your account. Please verify your email address by clicking the button below.')
            ->action('Verify Email Address', $url)
            ->line('This verification link will expire in ' . config('auth.verification.expire', 60) . ' minutes.')
            ->line('If you did not create a DeraNexa account, no further action is required.')
            ->salutation('The DeraNexa Team');
    }
}
