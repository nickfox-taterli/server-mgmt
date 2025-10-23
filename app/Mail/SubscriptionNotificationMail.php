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
        // 调试日志：记录邮件内容构建时的数据状态
        \Log::debug('邮件内容构建', [
            'total_notifications' => $this->notifications->count(),
            'notifications_with_assets' => $this->notifications->filter(function($n) { return $n->asset; })->count(),
            'notifications_without_assets' => $this->notifications->filter(function($n) { return !$n->asset; })->count(),
            'notification_details' => $this->notifications->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'asset_id' => $notification->asset_id,
                    'asset_exists' => !is_null($notification->asset),
                    'asset_name' => $notification->asset ? $notification->asset->name : 'NULL',
                    'notification_type' => $notification->notification_type,
                ];
            })->toArray(),
        ]);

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
