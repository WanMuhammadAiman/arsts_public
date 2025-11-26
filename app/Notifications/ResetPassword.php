<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPassword extends Notification
{
    public $token;

    /**
     * Create a notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Build the mail message.
     */
    public function toMail($notifiable)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('🔐 Reset Your ARSTS Password')
            ->greeting('Hello!')
            ->line('We received a request to reset your password for your ARSTS account.')
            ->line('Click the button below to create a new password. This link is valid for the next 60 minutes.')
            ->action('Reset Password', $resetUrl)
            ->line('If you didn’t request this, no worries — you can safely ignore this email.')
            ->salutation('Regards, ARSTS Team');
    }
}
