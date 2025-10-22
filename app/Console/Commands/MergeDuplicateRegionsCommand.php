<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Region;
use Illuminate\Support\Facades\DB;

class MergeDuplicateRegionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'regions:merge-duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '合并重复的地区代码，确保地区代码全局唯一';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('开始查找重复的地区代码...');

        // 查找重复的地区代码
        $duplicates = DB::table('regions')
            ->select('code', DB::raw('count(*) as count'))
            ->groupBy('code')
            ->having('count', '>', 1)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('没有发现重复的地区代码。');
            return 0;
        }

        $this->info("发现 {$duplicates->count()} 个重复的地区代码：");
        
        foreach ($duplicates as $duplicate) {
            $this->line("- {$duplicate->code} (重复 {$duplicate->count} 次)");
        }

        if (!$this->confirm('是否要合并这些重复的地区代码？')) {
            $this->info('操作已取消。');
            return 0;
        }

        // 合并重复的地区代码
        foreach ($duplicates as $duplicate) {
            $this->line("\n正在处理地区代码: {$duplicate->code}");
            
            // 获取所有重复的地区记录
            $regions = Region::where('code', $duplicate->code)->get();
            
            if ($regions->count() <= 1) {
                continue;
            }

            // 选择第一个作为主记录
            $primaryRegion = $regions->first();
            $this->line("主记录: ID {$primaryRegion->id}, 名称: {$primaryRegion->name}");

            // 合并名称（如果主记录名称为空，使用其他记录的名称）
            if (empty($primaryRegion->name)) {
                foreach ($regions as $region) {
                    if (!empty($region->name)) {
                        $primaryRegion->name = $region->name;
                        break;
                    }
                }
                $primaryRegion->save();
                $this->line("更新主记录名称为: {$primaryRegion->name}");
            }

            // 将其他记录的资产关联到主记录
            $mergedAssetsCount = 0;
            foreach ($regions->skip(1) as $duplicateRegion) {
                $assetsCount = DB::table('assets')
                    ->where('region_id', $duplicateRegion->id)
                    ->count();
                
                if ($assetsCount > 0) {
                    DB::table('assets')
                        ->where('region_id', $duplicateRegion->id)
                        ->update(['region_id' => $primaryRegion->id]);
                    $mergedAssetsCount += $assetsCount;
                    $this->line("将 {$assetsCount} 个资产从地区 ID {$duplicateRegion->id} 迁移到主记录");
                }

                // 删除重复记录
                $duplicateRegion->delete();
                $this->line("删除重复地区记录 ID {$duplicateRegion->id}");
            }

            $this->info("地区代码 {$duplicate->code} 合并完成，迁移了 {$mergedAssetsCount} 个资产。");
        }

        $this->info("\n所有重复地区代码合并完成！");
        return 0;
    }
}
