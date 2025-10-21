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
            'provider_name' => 'nullable|string|max:255',
            'provider_website' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_note' => 'nullable|string',
            'region_code' => 'nullable|string|max:50',
            'region_name' => 'nullable|string|max:255',
            'specs' => 'nullable|array',
            'ip_addresses' => 'nullable|array',
            'ip_blocks' => 'nullable|array',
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

            // 处理供应商账号
            $providerAccount = null;
            if ($provider && $request->account_name) {
                $providerAccount = ProviderAccount::firstOrCreate(
                    [
                        'provider_id' => $provider->id,
                        'account_name' => $request->account_name
                    ],
                    ['note' => $request->account_note]
                );
            }

            // 处理地区
            $region = null;
            if ($provider && $request->region_code) {
                $region = Region::firstOrCreate(
                    [
                        'provider_id' => $provider->id,
                        'code' => $request->region_code
                    ],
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
        $providers = Provider::with('accounts', 'regions')->get();
        return response()->json($providers);
    }

    public function index()
    {
        $assets = Asset::with(['provider', 'providerAccount', 'region', 'serverSpec', 'hostingSpec', 'emailSpec', 'ipAddresses', 'ipBlocks'])->get();
        return response()->json($assets);
    }
}
