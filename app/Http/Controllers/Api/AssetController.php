<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Provider;
use App\Models\ProviderAccount;
use App\Models\Region;
use App\Models\ServerSpec;
use App\Models\HostingSpec;
use App\Models\EmailSpec;
use App\Models\IpAddress;
use App\Models\IpBlock;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AssetController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:server,hosting,email,ip_blocks',
            'name' => 'required|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'provider_name' => 'required|string|max:255',
            'provider_website' => 'nullable|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_note' => 'nullable|string',
            'region_code' => 'nullable|string|max:50',
            'region_name' => 'nullable|string|max:255',
            'specs' => 'nullable|array',
            'ip_addresses' => 'nullable|array',
            'ip_blocks' => 'nullable|array',
            'subscription' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            // 处理供应商
            $provider = null;
            if ($request->provider_name) {
                $provider = Provider::firstOrCreate(
                    ['name' => $request->provider_name],
                    ['website' => $request->provider_website]
                );
            }

            // 处理供应商账号 - 必须有账号名称
            if (!$provider || !$request->account_name) {
                throw new \Exception('供应商名称和账号名称为必填项');
            }
            
            // 查找现有账号（全局查找，不管属于哪个供应商）
            $providerAccount = ProviderAccount::where('account_name', $request->account_name)->first();
            
            if ($providerAccount) {
                // 如果账号已存在，直接引用，不更新任何信息
                // 账号与供应商无关，保持原有关联
            } else {
                // 创建新账号
                $providerAccount = ProviderAccount::create([
                    'provider_id' => $provider->id,
                    'account_name' => $request->account_name,
                    'note' => $request->account_note
                ]);
            }

            // 处理地区
            $region = null;
            if ($request->region_code) {
                $region = Region::firstOrCreate(
                    ['code' => $request->region_code],
                    ['name' => $request->region_name]
                );
            }

            // 创建资产
            $asset = Asset::create([
                'type' => $request->type,
                'name' => $request->name,
                'provider_id' => $provider?->id,
                'provider_account_id' => $providerAccount?->id,
                'region_id' => $region?->id,
                'purpose' => $request->purpose,
                'notes' => $request->notes,
            ]);

            // 根据类型创建规格
            if ($request->specs && is_array($request->specs)) {
                switch ($request->type) {
                    case 'server':
                        ServerSpec::create(array_merge($request->specs, ['asset_id' => $asset->id]));
                        break;
                    case 'hosting':
                        HostingSpec::create(array_merge($request->specs, ['asset_id' => $asset->id]));
                        break;
                    case 'email':
                        EmailSpec::create(array_merge($request->specs, ['asset_id' => $asset->id]));
                        break;
                }
            }

            // 处理IP地址
            if ($request->ip_addresses && is_array($request->ip_addresses)) {
                foreach ($request->ip_addresses as $ip) {
                    IpAddress::create(array_merge($ip, ['asset_id' => $asset->id]));
                }
            }

            // 处理IP块
            if ($request->ip_blocks && is_array($request->ip_blocks)) {
                foreach ($request->ip_blocks as $block) {
                    IpBlock::create(array_merge($block, ['asset_id' => $asset->id]));
                }
            }

            // 处理订阅信息
            if ($request->subscription && is_array($request->subscription)) {
                $subscriptionData = $request->subscription;
                
                // 处理价格（转换为分）
                if (isset($subscriptionData['price'])) {
                    $subscriptionData['price_cents'] = (int) round($subscriptionData['price'] * 100);
                    unset($subscriptionData['price']);
                }
                
                Subscription::create(array_merge($subscriptionData, ['asset_id' => $asset->id]));
            }

            DB::commit();

            return response()->json([
                'message' => '资产创建成功',
                'asset' => $asset->load(['provider', 'providerAccount', 'region'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => '创建失败: ' . $e->getMessage()], 500);
        }
    }

    public function getProviders()
    {
        $providers = Provider::with('accounts')->get();
        return response()->json($providers);
    }

    public function searchProviders(Request $request)
    {
        $query = $request->get('q');
        $providers = Provider::where('name', 'LIKE', "%{$query}%")
            ->select('id', 'name', 'website')
            ->get();
        return response()->json($providers);
    }

    public function searchAccounts(Request $request)
    {
        $query = $request->get('q');
        $providerId = $request->get('provider_id');
        
        $accounts = ProviderAccount::with('provider')
            ->where('account_name', 'LIKE', "%{$query}%");
            
        if ($providerId) {
            $accounts->where('provider_id', $providerId);
        }
        
        $accounts = $accounts->select('id', 'provider_id', 'account_name', 'note')->get();
        return response()->json($accounts);
    }

    public function searchRegions(Request $request)
    {
        $query = $request->get('q');
        
        $regions = Region::where('code', 'LIKE', "%{$query}%")
            ->select('id', 'code', 'name')
            ->get();
            
        return response()->json($regions);
    }

    public function getPanelPrefixes(Request $request)
    {
        $type = $request->get('type');
        $query = $request->get('q');
        
        $prefixes = [];
        
        if ($type === 'hosting') {
            // 从虚拟主机规格中获取控制面板前缀
            $panels = HostingSpec::whereNotNull('panel')
                ->where('panel', '!=', '')
                ->pluck('panel')
                ->unique()
                ->filter(function($panel) use ($query) {
                    return !$query || stripos($panel, $query) !== false;
                })
                ->take(10)
                ->values();
                
            $prefixes = $panels->map(function($panel) {
                // 提取常见的前缀，如 cPanel, Plesk, DirectAdmin 等
                if (preg_match('/^(cPanel|Plesk|DirectAdmin|Virtualmin|Webmin|ISPConfig|aaPanel|宝塔面板)/i', $panel, $matches)) {
                    return $matches[1];
                }
                return $panel;
            })->unique()->values();
        }
        
        return response()->json($prefixes);
    }

    public function getFilterOptions()
    {
        $providers = Provider::select('id', 'name')->orderBy('name')->get();
        $regions = Region::select('id', 'code', 'name')->orderBy('code')->get();
        
        return response()->json([
            'providers' => $providers,
            'regions' => $regions,
            'types' => [
                ['value' => 'server', 'label' => '服务器'],
                ['value' => 'hosting', 'label' => '虚拟主机'],
                ['value' => 'email', 'label' => '邮箱服务'],
                ['value' => 'ip_blocks', 'label' => 'IP地址块']
            ]
        ]);
    }

    public function index(Request $request)
    {
        $query = Asset::with(['provider', 'providerAccount', 'region', 'serverSpec', 'hostingSpec', 'emailSpec', 'ipAddresses' => function($query) {
            // IP地址排序：主IP优先，然后IPv4在IPv6之前
            $query->orderBy('is_primary', 'desc')
                  ->orderByRaw("CASE WHEN version = 4 THEN 0 ELSE 1 END")
                  ->orderBy('address');
        }, 'ipBlocks', 'subscription'])
            ->whereNull('deleted_at'); // 只显示未删除的资产

        // 搜索功能
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('purpose', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('notes', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('provider', function($providerQuery) use ($searchTerm) {
                      $providerQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('ipAddresses', function($ipQuery) use ($searchTerm) {
                      $ipQuery->where('address', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // 筛选功能
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // 内存筛选（服务器类型）
        if ($request->has('min_ram_mb') && is_numeric($request->min_ram_mb)) {
            $query->whereHas('serverSpec', function($q) use ($request) {
                $q->where('ram_mb', '>=', $request->min_ram_mb);
            });
        }

        // 硬盘筛选（服务器类型）
        if ($request->has('min_disk_gb') && is_numeric($request->min_disk_gb)) {
            $query->whereHas('serverSpec', function($q) use ($request) {
                $q->where('disk_gb', '>=', $request->min_disk_gb);
            });
        }

        // 虚拟主机磁盘空间筛选
        if ($request->has('min_hosting_disk_mb') && is_numeric($request->min_hosting_disk_mb)) {
            $query->whereHas('hostingSpec', function($q) use ($request) {
                $q->where('disk_mb', '>=', $request->min_hosting_disk_mb);
            });
        }

        // 虚拟主机带宽筛选
        if ($request->has('min_hosting_bandwidth_gb') && is_numeric($request->min_hosting_bandwidth_gb)) {
            $query->whereHas('hostingSpec', function($q) use ($request) {
                $q->where('bandwidth_gb', '>=', $request->min_hosting_bandwidth_gb);
            });
        }

        // 供应商筛选
        if ($request->has('provider_id') && !empty($request->provider_id)) {
            $query->where('provider_id', $request->provider_id);
        }

        // 地区筛选
        if ($request->has('region_id') && !empty($request->region_id)) {
            $query->where('region_id', $request->region_id);
        }

        // 过滤已过期且续费决定为取消的资产
        $query->whereHas('subscription', function($subscriptionQuery) {
            $subscriptionQuery->where(function($q) {
                $q->whereNull('next_due_date')
                  ->orWhere('next_due_date', '>', now())
                  ->orWhere('decision', '!=', 'cancel');
            });
        })->orWhereDoesntHave('subscription');

        // 排序功能：按过期时间排序，过期距离越近越靠前，已过期的更靠前
        $query->orderByRaw("
            CASE 
                WHEN EXISTS (
                    SELECT 1 FROM subscriptions 
                    WHERE subscriptions.asset_id = assets.id 
                    AND subscriptions.next_due_date IS NOT NULL
                ) THEN
                    CASE 
                        WHEN (SELECT next_due_date FROM subscriptions WHERE subscriptions.asset_id = assets.id LIMIT 1) < NOW() THEN
                            DATEDIFF(NOW(), (SELECT next_due_date FROM subscriptions WHERE subscriptions.asset_id = assets.id LIMIT 1)) * -1
                        ELSE
                            DATEDIFF((SELECT next_due_date FROM subscriptions WHERE subscriptions.asset_id = assets.id LIMIT 1), NOW())
                    END
                ELSE
                    999999
            END ASC
        ");

        // 分页
        $perPage = $request->get('per_page', 10);
        $assets = $query->paginate($perPage);

        return response()->json($assets);
    }

    public function show($id)
    {
        $asset = Asset::with(['provider', 'providerAccount', 'region', 'serverSpec', 'hostingSpec', 'emailSpec', 'ipAddresses' => function($query) {
            // IP地址排序：主IP优先，然后IPv4在IPv6之前
            $query->orderBy('is_primary', 'desc')
                  ->orderByRaw("CASE WHEN version = 4 THEN 0 ELSE 1 END")
                  ->orderBy('address');
        }, 'ipBlocks', 'subscription'])
            ->find($id);
        
        if (!$asset) {
            return response()->json(['error' => '资产不存在'], 404);
        }
        
        return response()->json($asset);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:server,hosting,email,ip_blocks',
            'name' => 'required|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'provider_name' => 'required|string|max:255',
            'provider_website' => 'nullable|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_note' => 'nullable|string',
            'region_code' => 'nullable|string|max:50',
            'region_name' => 'nullable|string|max:255',
            'specs' => 'nullable|array',
            'ip_addresses' => 'nullable|array',
            'ip_blocks' => 'nullable|array',
            'subscription' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $asset = Asset::find($id);
            if (!$asset) {
                return response()->json(['error' => '资产不存在'], 404);
            }

            // 处理供应商
            $provider = null;
            if ($request->provider_name) {
                $provider = Provider::firstOrCreate(
                    ['name' => $request->provider_name],
                    ['website' => $request->provider_website]
                );
            }

            // 处理供应商账号 - 必须有账号名称
            if (!$provider || !$request->account_name) {
                throw new \Exception('供应商名称和账号名称为必填项');
            }
            
            // 查找现有账号（全局查找，不管属于哪个供应商）
            $providerAccount = ProviderAccount::where('account_name', $request->account_name)->first();
            
            if ($providerAccount) {
                // 如果账号已存在，直接引用，不更新任何信息
                // 账号与供应商无关，保持原有关联
            } else {
                // 创建新账号
                $providerAccount = ProviderAccount::create([
                    'provider_id' => $provider->id,
                    'account_name' => $request->account_name,
                    'note' => $request->account_note
                ]);
            }

            // 处理地区
            $region = null;
            if ($request->region_code) {
                $region = Region::firstOrCreate(
                    ['code' => $request->region_code],
                    ['name' => $request->region_name]
                );
            }

            // 更新资产
            $asset->update([
                'type' => $request->type,
                'name' => $request->name,
                'provider_id' => $provider?->id,
                'provider_account_id' => $providerAccount?->id,
                'region_id' => $region?->id,
                'purpose' => $request->purpose,
                'notes' => $request->notes,
            ]);

            // 删除旧的规格
            switch ($request->type) {
                case 'server':
                    $asset->serverSpec()?->delete();
                    break;
                case 'hosting':
                    $asset->hostingSpec()?->delete();
                    break;
                case 'email':
                    $asset->emailSpec()?->delete();
                    break;
            }

            // 创建新的规格
            if ($request->specs && is_array($request->specs)) {
                switch ($request->type) {
                    case 'server':
                        ServerSpec::create(array_merge($request->specs, ['asset_id' => $asset->id]));
                        break;
                    case 'hosting':
                        HostingSpec::create(array_merge($request->specs, ['asset_id' => $asset->id]));
                        break;
                    case 'email':
                        EmailSpec::create(array_merge($request->specs, ['asset_id' => $asset->id]));
                        break;
                }
            }

            // 删除旧的IP地址
            $asset->ipAddresses()->delete();
            
            // 处理IP地址
            if ($request->ip_addresses && is_array($request->ip_addresses)) {
                foreach ($request->ip_addresses as $ip) {
                    IpAddress::create(array_merge($ip, ['asset_id' => $asset->id]));
                }
            }

            // 删除旧的IP块
            $asset->ipBlocks()->delete();
            
            // 处理IP块
            if ($request->ip_blocks && is_array($request->ip_blocks)) {
                foreach ($request->ip_blocks as $block) {
                    IpBlock::create(array_merge($block, ['asset_id' => $asset->id]));
                }
            }

            // 删除旧的订阅信息
            $asset->subscription()?->delete();
            
            // 处理订阅信息
            if ($request->subscription && is_array($request->subscription)) {
                $subscriptionData = $request->subscription;
                
                // 处理价格（转换为分）
                if (isset($subscriptionData['price'])) {
                    $subscriptionData['price_cents'] = (int) round($subscriptionData['price'] * 100);
                    unset($subscriptionData['price']);
                }
                
                Subscription::create(array_merge($subscriptionData, ['asset_id' => $asset->id]));
            }

            DB::commit();

            return response()->json([
                'message' => '资产更新成功',
                'asset' => $asset->load(['provider', 'providerAccount', 'region'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => '更新失败: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $asset = Asset::find($id);
            if (!$asset) {
                return response()->json(['error' => '资产不存在'], 404);
            }

            $asset->delete();

            return response()->json(['message' => '资产删除成功']);

        } catch (\Exception $e) {
            return response()->json(['error' => '删除失败: ' . $e->getMessage()], 500);
        }
    }
}
