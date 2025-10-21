<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class SubscriptionNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * 需要通知的订阅集合
     *
     * @var \Illuminate\Support\Collection
     */
    public $notifications;

    /**
     * Create a new message instance.
     */
    public function __construct(Collection $notifications)
    {
        $this->notifications = $notifications;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $expiredCount = $this->notifications->where('notification_type', 'expired')->count();
        $expiringCount = $this->notifications->where('notification_type', '!=', 'expired')->count();
        
        $subject = '订阅通知';
        if ($expiredCount > 0 && $expiringCount > 0) {
            $subject .= " - {$expiredCount}个已过期, {$expiringCount}个即将到期";
        } elseif ($expiredCount > 0) {
            $subject .= " - {$expiredCount}个已过期";
        } elseif ($expiringCount > 0) {
            $subject .= " - {$expiringCount}个即将到期";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription-notification',
            with: [
                'notifications' => $this->notifications,
                'expiredNotifications' => $this->notifications->where('notification_type', 'expired'),
                'expiringNotifications' => $this->notifications->where('notification_type', '!=', 'expired'),
                'totalExpired' => $this->notifications->where('notification_type', 'expired')->count(),
                'totalExpiring' => $this->notifications->where('notification_type', '!=', 'expired')->count(),
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
