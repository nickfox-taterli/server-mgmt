<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'currency',
        'price_cents',
        'billing_period',
        'period_count',
        'start_date',
        'next_due_date',
        'auto_renew',
        'decision',
        'notify_mask',
    ];

    protected $casts = [
        'start_date' => 'date',
        'next_due_date' => 'date',
        'auto_renew' => 'boolean',
        'price_cents' => 'integer',
        'period_count' => 'integer',
        'notify_mask' => 'integer',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function renewalLogs()
    {
        return $this->hasMany(RenewalLog::class);
    }

    /**
     * 获取格式化的价格
     */
    public function getFormattedPriceAttribute()
    {
        $currencySymbols = [
            'CNY' => '¥',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
        ];

        $symbol = $currencySymbols[$this->currency] ?? $this->currency;
        $price = $this->price_cents / 100;

        return $symbol . number_format($price, 2);
    }

    /**
     * 获取计费周期描述
     */
    public function getBillingPeriodDescriptionAttribute()
    {
        $periods = [
            'hourly' => '小时',
            'daily' => '天',
            'monthly' => '月',
            'yearly' => '年',
            'one_time' => '一次性',
        ];

        $period = $periods[$this->billing_period] ?? $this->billing_period;
        
        if ($this->period_count > 1 && $this->billing_period !== 'one_time') {
            return $this->period_count . $period;
        }
        
        return $period;
    }

    /**
     * 获取决策描述
     */
    public function getDecisionDescriptionAttribute()
    {
        $decisions = [
            'undecided' => '未决定',
            'renew' => '续费',
            'cancel' => '取消',
        ];

        return $decisions[$this->decision] ?? $this->decision;
    }

    /**
     * 检查是否即将到期（30天内）
     */
    public function isExpiringSoon()
    {
        return $this->next_due_date && 
               $this->next_due_date->lte(now()->addDays(30)) && 
               $this->next_due_date->gt(now());
    }

    /**
     * 检查是否已过期
     */
    public function isExpired()
    {
        return $this->next_due_date && $this->next_due_date->lt(now());
    }

    /**
     * 获取到期状态
     */
    public function getDueStatusAttribute()
    {
        if (!$this->next_due_date) {
            return 'unknown';
        }

        if ($this->isExpired()) {
            return 'expired';
        }

        if ($this->isExpiringSoon()) {
            return 'expiring';
        }

        return 'active';
    }

    /**
     * 获取到期状态描述
     */
    public function getDueStatusDescriptionAttribute()
    {
        $statuses = [
            'expired' => '已过期',
            'expiring' => '即将到期',
            'active' => '正常',
            'unknown' => '未知',
        ];

        return $statuses[$this->getDueStatusAttribute()] ?? '未知';
    }

    /**
     * 获取到期状态样式类
     */
    public function getDueStatusClassAttribute()
    {
        $classes = [
            'expired' => 'bg-red-100 text-red-800',
            'expiring' => 'bg-yellow-100 text-yellow-800',
            'active' => 'bg-green-100 text-green-800',
            'unknown' => 'bg-gray-100 text-gray-800',
        ];

        return $classes[$this->getDueStatusAttribute()] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * 获取距离到期的天数
     */
    public function getDaysUntilDueAttribute()
    {
        if (!$this->next_due_date) {
            return null;
        }

        $now = now();
        $dueDate = $this->next_due_date;
        
        if ($dueDate->lt($now)) {
            // 已过期，返回负数
            return (int) $now->diffInDays($dueDate) * -1;
        }
        
        return (int) $now->diffInDays($dueDate);
    }

    /**
     * 获取到期天数的描述
     */
    public function getDaysUntilDueDescriptionAttribute()
    {
        $days = $this->days_until_due;
        
        if ($days === null) {
            return '无到期日期';
        }
        
        if ($days < 0) {
            return '已过期 ' . abs($days) . ' 天';
        } elseif ($days === 0) {
            return '今天到期';
        } elseif ($days === 1) {
            return '明天到期';
        } else {
            return "还有 {$days} 天到期";
        }
    }
}
