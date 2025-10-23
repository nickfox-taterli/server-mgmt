<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\RenewalLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionNotificationMail;

class CheckSubscriptionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '检查订阅并发送通知邮件';

    /**
     * 通知类型常量
     */
    const NOTIFY_30_DAYS = 1;
    const NOTIFY_7_DAYS = 2;
    const NOTIFY_1_DAY = 4;
    const NOTIFY_EXPIRED = 8;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('开始检查订阅通知...');

        $notifications = $this->getNotifications();

        if ($notifications->isEmpty()) {
            $this->info('没有需要通知的订阅。');
            return 0;
        }

        $this->info("找到 {$notifications->count()} 个需要通知的订阅。");

        // 调试日志：记录最终筛选出的通知数据
        \Log::debug('最终筛选的通知数据', [
            'total_count' => $notifications->count(),
            'expired_count' => $notifications->where('notification_type', 'expired')->count(),
            'expiring_count' => $notifications->where('notification_type', '!=', 'expired')->count(),
            'notifications_with_missing_assets' => $notifications->filter(function($n) { return !$n->asset; })->count(),
            'notification_summary' => $notifications->map(function($notification) {
                return [
                    'subscription_id' => $notification->id,
                    'asset_id' => $notification->asset_id,
                    'asset_name' => $notification->asset ? $notification->asset->name : 'NULL',
                    'asset_deleted_at' => $notification->asset ? $notification->asset->deleted_at : 'NULL',
                    'notification_type' => $notification->notification_type,
                    'notification_reason' => $notification->notification_reason,
                ];
            })->toArray(),
        ]);

        // 发送邮件
        $recipient = config('subscription.notify_email', 'taterli1024@gmail.com');
        
        try {
            Mail::to($recipient)->send(new SubscriptionNotificationMail($notifications));
            $this->info("通知邮件已发送到: {$recipient}");

            // 更新通知状态
            $this->updateNotificationStatus($notifications);
            
            $this->info('通知状态已更新。');
        } catch (\Exception $e) {
            $this->error("发送邮件失败: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * 获取需要通知的订阅
     */
    private function getNotifications()
    {
        $subscriptions = collect();
        $now = now();

        // 获取所有订阅，预加载相关关系（包括软删除的资产）
        Subscription::with(['asset' => function($query) {
            $query->withTrashed();
        }, 'asset.providerAccount', 'asset.provider'])->get()->each(function ($subscription) use ($now, &$subscriptions) {
            // 调试日志：检查订阅和关联资产状态
            \Log::debug('检查订阅', [
                'subscription_id' => $subscription->id,
                'asset_id' => $subscription->asset_id,
                'asset_exists' => !is_null($subscription->asset),
                'asset_name' => $subscription->asset ? $subscription->asset->name : 'NULL',
                'asset_deleted_at' => $subscription->asset ? $subscription->asset->deleted_at : 'NULL',
                'provider_account_id' => $subscription->asset ? $subscription->asset->provider_account_id : 'NULL',
                'provider_account_exists' => $subscription->asset && !is_null($subscription->asset->providerAccount),
                'provider_account_name' => ($subscription->asset && $subscription->asset->providerAccount) ? $subscription->asset->providerAccount->account_name : 'NULL',
            ]);
            if (!$subscription->next_due_date) {
                return;
            }

            // 决策为取消的订阅不发送通知
            if ($subscription->decision === 'cancel') {
                return;
            }

            $daysUntilDue = $subscription->days_until_due;
            $notifyMask = $subscription->notify_mask;

            // 检查已过期
            if ($daysUntilDue < 0) {
                // 决策为续费的订阅，过期后每天都会连续通知
                if ($subscription->decision === 'renew') {
                    $subscription->notification_type = 'expired_daily';
                    $subscription->notification_reason = '已过期 ' . abs($daysUntilDue) . ' 天 (需要续费)';
                    $subscriptions->push($subscription);
                    return;
                }
                // 决策为未决定的订阅，只通知一次过期
                elseif ($subscription->decision === 'undecided' && !($notifyMask & self::NOTIFY_EXPIRED)) {
                    $subscription->notification_type = 'expired';
                    $subscription->notification_reason = '已过期 ' . abs($daysUntilDue) . ' 天';
                    $subscriptions->push($subscription);
                    return;
                }
            }

            // 只有决策为未决定或续费的订阅才发送到期前通知
            if (in_array($subscription->decision, ['undecided', 'renew'])) {
                // 检查30天提醒
                if ($daysUntilDue <= 30 && $daysUntilDue > 7 && !($notifyMask & self::NOTIFY_30_DAYS)) {
                    $subscription->notification_type = '30_days';
                    $subscription->notification_reason = "还有 {$daysUntilDue} 天到期";
                    $subscriptions->push($subscription);
                    return;
                }

                // 检查7天提醒
                if ($daysUntilDue <= 7 && $daysUntilDue > 1 && !($notifyMask & self::NOTIFY_7_DAYS)) {
                    $subscription->notification_type = '7_days';
                    $subscription->notification_reason = "还有 {$daysUntilDue} 天到期";
                    $subscriptions->push($subscription);
                    return;
                }

                // 检查1天提醒
                if ($daysUntilDue <= 1 && $daysUntilDue >= 0 && !($notifyMask & self::NOTIFY_1_DAY)) {
                    if ($daysUntilDue === 0) {
                        $subscription->notification_reason = '今天到期';
                    } else {
                        $subscription->notification_reason = '明天到期';
                    }
                    $subscription->notification_type = '1_day';
                    $subscriptions->push($subscription);
                    return;
                }
            }
        });

        return $subscriptions;
    }

    /**
     * 更新通知状态
     */
    private function updateNotificationStatus($notifications)
    {
        foreach ($notifications as $subscription) {
            $newMask = $subscription->notify_mask;
            
            switch ($subscription->notification_type) {
                case 'expired':
                    $newMask |= self::NOTIFY_EXPIRED;
                    $action = 'notified_expired';
                    break;
                case 'expired_daily':
                    // 每日过期通知不更新位图，因为需要每天重复通知
                    $action = 'notified_expired_daily';
                    // 不更新notify_mask，保持原样以便下次继续通知
                    $this->recordNotificationLog($subscription, $action);
                    continue 2;
                case '30_days':
                    $newMask |= self::NOTIFY_30_DAYS;
                    $action = 'notified_30d';
                    break;
                case '7_days':
                    $newMask |= self::NOTIFY_7_DAYS;
                    $action = 'notified_7d';
                    break;
                case '1_day':
                    $newMask |= self::NOTIFY_1_DAY;
                    $action = 'notified_1d';
                    break;
                default:
                    continue 2;
            }

            // 更新通知位图（只更新notify_mask字段）
            Subscription::where('id', $subscription->id)->update(['notify_mask' => $newMask]);

            // 记录通知日志
            $this->recordNotificationLog($subscription, $action);
        }
    }

    /**
     * 记录通知日志
     */
    private function recordNotificationLog($subscription, $action)
    {
        RenewalLog::create([
            'subscription_id' => $subscription->id,
            'action' => $action,
            'detail' => $subscription->notification_reason,
        ]);
    }
}
