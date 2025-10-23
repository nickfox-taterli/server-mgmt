<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\RenewalLog;
use Illuminate\Console\Command;

class ClearSubscriptionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '清除所有订阅通知状态';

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
        $this->info('开始清除所有订阅通知状态...');

        // 获取所有订阅
        $subscriptions = Subscription::all();
        $count = $subscriptions->count();

        if ($count === 0) {
            $this->info('没有找到任何订阅。');
            return 0;
        }

        $this->info("找到 {$count} 个订阅，准备清除通知状态...");

        // 确认操作
        if (!$this->confirm('确定要清除所有订阅的通知状态吗？这将重置所有 notify_mask 字段为 0。')) {
            $this->info('操作已取消。');
            return 0;
        }

        // 清除所有通知状态
        $updated = Subscription::query()->update(['notify_mask' => 0]);

        $this->info("已成功清除 {$updated} 个订阅的通知状态。");

        // 可选：询问是否清除相关的通知日志
        if ($this->confirm('是否同时清除所有通知日志记录？')) {
            $deletedLogs = RenewalLog::where('action', 'like', 'notified_%')->delete();
            $this->info("已删除 {$deletedLogs} 条通知日志记录。");
        }

        $this->info('订阅通知状态清除完成！');
        return 0;
    }
}
