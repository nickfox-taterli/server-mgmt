<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>订阅通知</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .header h1 {
            color: #495057;
            margin: 0;
            font-size: 24px;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            border-left: 4px solid #007bff;
        }
        .summary p {
            margin: 5px 0;
            font-size: 14px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #495057;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
        }
        .expired h2 {
            color: #dc3545;
            border-left: 4px solid #dc3545;
            padding-left: 10px;
        }
        .expiring h2 {
            color: #ffc107;
            border-left: 4px solid #ffc107;
            padding-left: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px 8px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        .asset-name {
            font-weight: 600;
            color: #495057;
        }
        .asset-name a {
            color: #007bff;
            text-decoration: none;
        }
        .asset-name a:hover {
            text-decoration: underline;
        }
        .account-name {
            font-size: 13px;
            color: #6c757d;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .status-expired {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-expired-daily {
            background-color: #f5c6cb;
            color: #721c24;
            font-weight: bold;
        }
        .status-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .price {
            font-weight: 600;
            color: #28a745;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }
        .no-data {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 订阅通知报告</h1>
            <p style="color: #6c757d; margin: 5px 0 0 0;">{{ now()->format('Y年m月d日 H:i') }}</p>
        </div>

        <div class="summary">
            <p><strong>📊 统计摘要：</strong></p>
            @if($totalExpired > 0)
                <p>🔴 已过期订阅：<strong>{{ $totalExpired }}</strong> 个</p>
            @endif
            @if($totalExpiring > 0)
                <p>🟡 即将到期订阅：<strong>{{ $totalExpiring }}</strong> 个</p>
            @endif
            <p>📧 共计：<strong>{{ $notifications->count() }}</strong> 个需要关注</p>
        </div>

        {{-- 已过期的订阅 --}}
        @if($totalExpired > 0)
        <div class="section expired">
            <h2>🔴 已过期订阅</h2>
            <table>
                <thead>
                    <tr>
                        <th>资产名称</th>
                        <th>账号</th>
                        <th>价格</th>
                        <th>计费周期</th>
                        <th>到期日期</th>
                        <th>过期天数</th>
                        <th>自动续费</th>
                        <th>决策</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expiredNotifications as $notification)
                    @php
                        // 调试日志：记录邮件模板渲染时的数据状态
                        \Log::debug('邮件模板渲染 - 已过期订阅', [
                            'notification_id' => $notification->id,
                            'subscription_id' => $notification->id,
                            'asset_id' => $notification->asset_id,
                            'asset_object' => $notification->asset,
                            'asset_name' => $notification->asset ? $notification->asset->name : 'NULL',
                            'asset_deleted_at' => $notification->asset ? $notification->asset->deleted_at : 'NULL',
                            'provider_account' => $notification->asset ? $notification->asset->providerAccount : 'NULL',
                            'provider_account_name' => ($notification->asset && $notification->asset->providerAccount) ? $notification->asset->providerAccount->account_name : 'NULL',
                        ]);
                    @endphp
                    <tr>
                        <td class="asset-name">
                            @if($notification->asset && $notification->asset->name)
                                @php
                                    $assetUrl = '';
                                    if ($notification->asset->type === 'hosting' && $notification->asset->hostingSpec && $notification->asset->hostingSpec->domains) {
                                        $domains = $notification->asset->hostingSpec->domains;
                                        if (is_array($domains) && !empty($domains)) {
                                            $assetUrl = 'https://' . $domains[0];
                                        } elseif (is_string($domains) && !empty($domains)) {
                                            $assetUrl = 'https://' . $domains;
                                        }
                                    } elseif ($notification->asset->name && str_contains($notification->asset->name, '.')) {
                                        $assetUrl = 'https://' . $notification->asset->name;
                                    }
                                @endphp
                                @if(!empty($assetUrl))
                                    <a href="{{ $assetUrl }}" target="_blank">{{ $notification->asset->name }}</a>
                                @else
                                    {{ $notification->asset->name }}
                                @endif
                                @if($notification->asset->deleted_at)
                                    <span style="color: #dc3545; font-size: 12px; margin-left: 5px;">[已删除]</span>
                                @endif
                            @else
                                未知资产
                            @endif
                        </td>
                        <td class="account-name">{{ $notification->asset->providerAccount->account_name ?? '无账号' }}</td>
                        <td class="price">{{ $notification->formatted_price }}</td>
                        <td>{{ $notification->billing_period_description }}</td>
                        <td>{{ $notification->next_due_date ? $notification->next_due_date->format('Y-m-d') : '无' }}</td>
                        <td>
                            @if($notification->notification_type == 'expired_daily')
                                <span class="status-badge status-expired-daily">{{ $notification->notification_reason }}</span>
                            @else
                                <span class="status-badge status-expired">{{ $notification->notification_reason }}</span>
                            @endif
                        </td>
                        <td>{{ $notification->auto_renew ? '是' : '否' }}</td>
                        <td>{{ $notification->decision_description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- 即将到期的订阅 --}}
        @if($totalExpiring > 0)
        <div class="section expiring">
            <h2>🟡 即将到期订阅</h2>
            <table>
                <thead>
                    <tr>
                        <th>资产名称</th>
                        <th>账号</th>
                        <th>价格</th>
                        <th>计费周期</th>
                        <th>到期日期</th>
                        <th>剩余时间</th>
                        <th>自动续费</th>
                        <th>决策</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expiringNotifications as $notification)
                    @php
                        // 调试日志：记录邮件模板渲染时的数据状态
                        \Log::debug('邮件模板渲染 - 即将到期订阅', [
                            'notification_id' => $notification->id,
                            'subscription_id' => $notification->id,
                            'asset_id' => $notification->asset_id,
                            'asset_object' => $notification->asset,
                            'asset_name' => $notification->asset ? $notification->asset->name : 'NULL',
                            'asset_deleted_at' => $notification->asset ? $notification->asset->deleted_at : 'NULL',
                            'provider_account' => $notification->asset ? $notification->asset->providerAccount : 'NULL',
                            'provider_account_name' => ($notification->asset && $notification->asset->providerAccount) ? $notification->asset->providerAccount->account_name : 'NULL',
                        ]);
                    @endphp
                    <tr>
                        <td class="asset-name">
                            @if($notification->asset && $notification->asset->name)
                                @php
                                    $assetUrl = '';
                                    if ($notification->asset->type === 'hosting' && $notification->asset->hostingSpec && $notification->asset->hostingSpec->domains) {
                                        $domains = $notification->asset->hostingSpec->domains;
                                        if (is_array($domains) && !empty($domains)) {
                                            $assetUrl = 'https://' . $domains[0];
                                        } elseif (is_string($domains) && !empty($domains)) {
                                            $assetUrl = 'https://' . $domains;
                                        }
                                    } elseif ($notification->asset->name && str_contains($notification->asset->name, '.')) {
                                        $assetUrl = 'https://' . $notification->asset->name;
                                    }
                                @endphp
                                @if(!empty($assetUrl))
                                    <a href="{{ $assetUrl }}" target="_blank">{{ $notification->asset->name }}</a>
                                @else
                                    {{ $notification->asset->name }}
                                @endif
                                @if($notification->asset->deleted_at)
                                    <span style="color: #dc3545; font-size: 12px; margin-left: 5px;">[已删除]</span>
                                @endif
                            @else
                                未知资产
                            @endif
                        </td>
                        <td class="account-name">{{ $notification->asset->providerAccount->account_name ?? '无账号' }}</td>
                        <td class="price">{{ $notification->formatted_price }}</td>
                        <td>{{ $notification->billing_period_description }}</td>
                        <td>{{ $notification->next_due_date ? $notification->next_due_date->format('Y-m-d') : '无' }}</td>
                        <td>
                            @if($notification->notification_type == '1_day')
                                <span class="status-badge status-warning">{{ $notification->notification_reason }}</span>
                            @else
                                <span class="status-badge status-info">{{ $notification->notification_reason }}</span>
                            @endif
                        </td>
                        <td>{{ $notification->auto_renew ? '是' : '否' }}</td>
                        <td>{{ $notification->decision_description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="footer">
            <p>此邮件由系统自动发送，请勿回复。</p>
            <p>如有疑问，请联系管理员。</p>
        </div>
    </div>
</body>
</html>
