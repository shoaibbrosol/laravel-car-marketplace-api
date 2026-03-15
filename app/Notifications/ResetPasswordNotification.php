<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    private string $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token; 
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = url("/reset-password?token={$this->token}&email=" . urlencode($notifiable->getEmailForPasswordReset()));

        return (new MailMessage)
            ->subject('Reset Your Password')
            ->greeting('Hi ' . $notifiable->name . '!')
            ->line('We received a request to reset your password. If you initiated this request, please click the link below to set a new password for your account. 
            This link will expire in **' . config('auth.passwords.' . config('auth.defaults.passwords') . '.expire') . ' Minutes** for your security.')
            ->action('Reset Link', $resetUrl)
            ->line('If you didn’t request a password reset, you can safely ignore this email, your account is secure and no changes have been made.')
            ->line('Thank you,')
            ->salutation('Wise Wheels,' . PHP_EOL . 'Support Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
