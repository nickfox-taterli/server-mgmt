<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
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
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use DateInterval;

class AssetSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        
        // 清空现有数据（保持软删除的记录）
        Asset::withTrashed()->forceDelete();
        Provider::query()->delete();
        ProviderAccount::query()->delete();
        Region::query()->delete();
        ServerSpec::query()->delete();
        HostingSpec::query()->delete();
        EmailSpec::query()->delete();
        IpAddress::query()->delete();
        IpBlock::query()->delete();
        Subscription::query()->delete();

        // 创建供应商
        $providers = [];
        $providerNames = [
            ['阿里云', 'https://aliyun.com'],
            ['腾讯云', 'https://cloud.tencent.com'],
            ['华为云', 'https://www.huaweicloud.com'],
            ['AWS', 'https://aws.amazon.com'],
            ['Azure', 'https://azure.microsoft.com'],
            ['Google Cloud', 'https://cloud.google.com'],
            ['DigitalOcean', 'https://www.digitalocean.com'],
            ['Vultr', 'https://www.vultr.com'],
            ['Linode', 'https://www.linode.com'],
            ['Bandwagon', 'https://bwh81.net'],
            ['Contabo', 'https://contabo.com'],
            ['Hetzner', 'https://www.hetzner.com'],
            ['OVH', 'https://www.ovh.com'],
            ['Namecheap', 'https://www.namecheap.com'],
            ['GoDaddy', 'https://www.godaddy.com']
        ];

        foreach ($providerNames as $providerData) {
            $provider = Provider::create([
                'name' => $providerData[0],
                'website' => $providerData[1],
            ]);
            $providers[] = $provider;
        }

        // 创建地区
        $regions = [];
        $regionData = [
            ['CN', '中国'],
            ['HK', '香港'],
            ['US', '美国'],
            ['SG', '新加坡'],
            ['JP', '日本'],
            ['KR', '韩国'],
            ['DE', '德国'],
            ['GB', '英国'],
            ['FR', '法国'],
            ['CA', '加拿大'],
            ['AU', '澳大利亚'],
            ['NL', '荷兰'],
            ['IN', '印度'],
            ['BR', '巴西'],
            ['RU', '俄罗斯']
        ];

        foreach ($providers as $provider) {
            foreach ($regionData as $region) {
                if (rand(1, 3) > 1) { // 不是所有供应商都有所有地区
                    Region::create([
                        'provider_id' => $provider->id,
                        'code' => $region[0],
                        'name' => $region[1],
                    ]);
                }
            }
        }

        // 创建供应商账号
        $accounts = [];
        foreach ($providers as $provider) {
            $accountCount = rand(1, 3);
            for ($i = 0; $i < $accountCount; $i++) {
                $account = ProviderAccount::create([
                    'provider_id' => $provider->id,
                    'account_name' => $faker->firstName . $faker->randomNumber(3),
                    'note' => $faker->sentence,
                ]);
                $accounts[] = $account;
            }
        }

        // 生成200个测试资产
        for ($i = 0; $i < 200; $i++) {
            $type = ['server', 'hosting', 'email', 'ip_blocks'][rand(0, 3)];
            $provider = $providers[array_rand($providers)];
            $account = $provider->accounts()->inRandomOrder()->first();
            $region = $provider->regions()->inRandomOrder()->first();

            $asset = Asset::create([
                'type' => $type,
                'name' => $this->generateAssetName($type, $faker, $i),
                'provider_id' => $provider->id,
                'provider_account_id' => $account?->id,
                'region_id' => $region?->id,
                'purpose' => $faker->randomElement(['个人项目', '公司业务', '学习测试', '网站托管', 'API服务', '数据库服务', '备份存储', '开发环境']),
                'notes' => rand(1, 3) > 1 ? $faker->sentence : null,
            ]);

            // 根据类型创建规格
            switch ($type) {
                case 'server':
                    $this->createServerSpec($asset, $faker);
                    $this->createIpAddresses($asset, $faker);
                    break;
                case 'hosting':
                    $this->createHostingSpec($asset, $faker);
                    break;
                case 'email':
                    $this->createEmailSpec($asset, $faker);
                    break;
                case 'ip_blocks':
                    $this->createIpBlocks($asset, $faker);
                    break;
            }

            // 创建订阅信息
            if (rand(1, 10) > 2) { // 80%的概率有订阅信息
                $this->createSubscription($asset, $faker);
            }
        }

        $this->command->info('成功生成200个测试资产数据！');
    }

    private function generateAssetName($type, $faker, $index)
    {
        $prefixes = [
            'server' => ['服务器', 'VPS', '云主机', '专用服务器'],
            'hosting' => ['虚拟主机', '网站空间', '主机空间'],
            'email' => ['邮箱', '邮件服务', '企业邮箱'],
            'ip_blocks' => ['IP块', 'IP段', '地址块']
        ];

        $prefix = $prefixes[$type][array_rand($prefixes[$type])];
        $suffixes = ['Alpha', 'Beta', 'Gamma', 'Delta', 'Omega', 'Prime', 'Pro', 'Max', 'Ultra', 'Elite'];
        $suffix = $suffixes[array_rand($suffixes)];

        return "{$prefix}-{$suffix}-" . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
    }

    private function createServerSpec($asset, $faker)
    {
        ServerSpec::create([
            'asset_id' => $asset->id,
            'vcpu' => [1, 2, 4, 8, 16][array_rand([1, 2, 4, 8, 16])],
            'ram_mb' => [512, 1024, 2048, 4096, 8192, 16384][array_rand([512, 1024, 2048, 4096, 8192, 16384])],
            'disk_gb' => [20, 40, 80, 160, 320, 500][array_rand([20, 40, 80, 160, 320, 500])],
            'bandwidth_gb' => rand(0, 5) > 0 ? [1000, 2000, 5000, 10000][array_rand([1000, 2000, 5000, 10000])] : null,
            'port_mbps' => rand(0, 3) > 0 ? [10, 100, 1000][array_rand([10, 100, 1000])] : null,
        ]);
    }

    private function createHostingSpec($asset, $faker)
    {
        $panels = ['cPanel', 'Plesk', 'DirectAdmin', 'Virtualmin', '宝塔面板', 'aaPanel'];
        
        HostingSpec::create([
            'asset_id' => $asset->id,
            'disk_mb' => [1024, 2048, 5120, 10240, 20480][array_rand([1024, 2048, 5120, 10240, 20480])],
            'bandwidth_gb' => [100, 500, 1000, 5000][array_rand([100, 500, 1000, 5000])],
            'panel' => $panels[array_rand($panels)],
            'domains' => $faker->randomElements(['example.com', 'test.org', 'demo.net', 'site.cn'], rand(1, 3)),
        ]);
    }

    private function createEmailSpec($asset, $faker)
    {
        EmailSpec::create([
            'asset_id' => $asset->id,
            'mailbox_quota_mb' => [100, 500, 1024, 2048][array_rand([100, 500, 1024, 2048])],
            'domains' => $faker->randomElements(['example.com', 'test.org', 'demo.net', 'mail.cn'], rand(1, 3)),
        ]);
    }

    private function createIpAddresses($asset, $faker)
    {
        $ipCount = rand(1, 3);
        for ($i = 0; $i < $ipCount; $i++) {
            $isPrimary = $i === 0;
            $version = rand(0, 4) > 0 ? '4' : '6'; // 80%概率是IPv4
            
            if ($version === '4') {
                $address = $faker->ipv4;
                $netmask = '255.255.255.0';
                $cidr = '24';
                $gateway = $this->generateGateway($address, $netmask);
            } else {
                $address = $faker->ipv6;
                $netmask = '';
                $cidr = '64';
                $gateway = '';
            }

            IpAddress::create([
                'asset_id' => $asset->id,
                'version' => $version,
                'address' => $address,
                'gateway' => $gateway,
                'netmask' => $netmask,
                'cidr' => $cidr,
                'is_primary' => $isPrimary,
                'purpose' => $faker->randomElement(['主IP', '网站', '数据库', 'API', '管理']),
                'notes' => rand(1, 2) > 1 ? $faker->sentence : null,
            ]);
        }
    }

    private function createIpBlocks($asset, $faker)
    {
        $blockCount = rand(1, 2);
        for ($i = 0; $i < $blockCount; $i++) {
            $version = rand(0, 3) > 0 ? '4' : '6'; // 75%概率是IPv4
            
            if ($version === '4') {
                $cidr = sprintf('%s.%d.%d.0/%d', 
                    $faker->numberBetween(1, 223),
                    $faker->numberBetween(0, 255),
                    $faker->numberBetween(0, 255),
                    $faker->randomElement([24, 25, 26, 27, 28])
                );
            } else {
                $cidr = sprintf('2001:%x:%x::/%d',
                    $faker->numberBetween(0, 65535),
                    $faker->numberBetween(0, 65535),
                    $faker->randomElement([48, 56, 64])
                );
            }

            IpBlock::create([
                'asset_id' => $asset->id,
                'version' => $version,
                'cidr' => $cidr,
                'note' => $faker->randomElement(['主网段', '备用网段', '内网段', '公网段']),
            ]);
        }
    }

    private function createSubscription($asset, $faker)
    {
        $currencies = ['CNY', 'USD', 'EUR', 'GBP'];
        $periods = ['monthly', 'yearly', 'daily', 'hourly', 'one_time'];
        $decisions = ['renew', 'cancel', 'undecided'];
        
        $price = $faker->randomFloat(5, 5, 500);
        $billingPeriod = $periods[array_rand($periods)];
        $periodCount = $faker->randomElement([1, 3, 6, 12]);
        $startDate = $faker->dateTimeBetween('-2 years', '-1 month');
        $nextDueDate = clone $startDate;
        
        // 计算下次续费日期
        switch ($billingPeriod) {
            case 'monthly':
                $nextDueDate->add(new DateInterval("P{$periodCount}M"));
                break;
            case 'daily':
                $nextDueDate->add(new DateInterval("P{$periodCount}D"));
                break;
            case 'hourly':
                $nextDueDate->add(new DateInterval("PT{$periodCount}H"));
                break;
            case 'yearly':
                $nextDueDate->add(new DateInterval("P{$periodCount}Y"));
                break;
            case 'one_time':
                // 一次性付费没有续费日期
                $nextDueDate = null;
                break;
        }

        Subscription::create([
            'asset_id' => $asset->id,
            'currency' => $currencies[array_rand($currencies)],
            'price_cents' => (int) round($price * 100),
            'billing_period' => $billingPeriod,
            'period_count' => $periodCount,
            'start_date' => $startDate->format('Y-m-d'),
            'next_due_date' => $nextDueDate ? $nextDueDate->format('Y-m-d') : null,
            'decision' => $decisions[array_rand($decisions)],
            'auto_renew' => $faker->boolean(70), // 70%概率自动续费
        ]);
    }

    private function generateGateway($ip, $netmask)
    {
        $ipParts = explode('.', $ip);
        $netmaskParts = explode('.', $netmask);
        
        $gatewayParts = [];
        for ($i = 0; $i < 4; $i++) {
            $gatewayParts[] = ($ipParts[$i] & $netmaskParts[$i]) + ($i === 3 ? 1 : 0);
        }
        
        return implode('.', $gatewayParts);
    }
}
