<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RenewalLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id',
        'action',
        'detail',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * 获取操作描述
     */
    public function getActionDescriptionAttribute()
    {
        $actions = [
            'notified_30d' => '30天前提醒',
            'notified_7d' => '7天前提醒',
            'notified_1d' => '1天前提醒',
            'notified_expired' => '过期提醒',
            'renewed' => '已续费',
            'canceled' => '已取消',
            'auto_renewed' => '自动续费',
            'manual_renewed' => '手动续费',
            'payment_failed' => '支付失败',
            'suspended' => '已暂停',
            'reactivated' => '已重新激活',
        ];

        return $actions[$this->action] ?? $this->action;
    }

    /**
     * 获取操作类型
     */
    public function getActionTypeAttribute()
    {
        if (str_starts_with($this->action, 'notified_')) {
            return 'notification';
        }

        if (in_array($this->action, ['renewed', 'auto_renewed', 'manual_renewed'])) {
            return 'renewal';
        }

        if (in_array($this->action, ['canceled', 'suspended'])) {
            return 'termination';
        }

        if (in_array($this->action, ['reactivated'])) {
            return 'activation';
        }

        if (in_array($this->action, ['payment_failed'])) {
            return 'payment';
        }

        return 'other';
    }

    /**
     * 获取操作类型样式类
     */
    public function getActionTypeClassAttribute()
    {
        $classes = [
            'notification' => 'bg-blue-100 text-blue-800',
            'renewal' => 'bg-green-100 text-green-800',
            'termination' => 'bg-red-100 text-red-800',
            'activation' => 'bg-purple-100 text-purple-800',
            'payment' => 'bg-yellow-100 text-yellow-800',
            'other' => 'bg-gray-100 text-gray-800',
        ];

        return $classes[$this->getActionTypeAttribute()] ?? 'bg-gray-100 text-gray-800';
    }
}
