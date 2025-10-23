<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 检查是否存在provider_id字段，如果存在则删除外键约束
        if (Schema::hasColumn('regions', 'provider_id')) {
            try {
                Schema::table('regions', function (Blueprint $table) {
                    $table->dropForeign(['provider_id']);
                });
            } catch (\Exception $e) {
                // 外键可能不存在，忽略错误
            }

            // 删除现有的联合唯一索引
            try {
                Schema::table('regions', function (Blueprint $table) {
                    $table->dropUnique(['provider_id','code']);
                });
            } catch (\Exception $e) {
                // 索引可能不存在，忽略错误
            }

            // 删除provider_id列，因为地区代码应该是全局唯一的
            Schema::table('regions', function (Blueprint $table) {
                $table->dropColumn('provider_id');
            });
        }

        // 处理重复的地区代码数据
        $this->mergeDuplicateRegions();

        // 添加code的全局唯一约束（如果不存在）
        try {
            Schema::table('regions', function (Blueprint $table) {
                $table->unique('code');
            });
        } catch (\Exception $e) {
            // 唯一约束可能已存在，忽略错误
        }
    }

    /**
     * 合并重复的地区代码
     */
    private function mergeDuplicateRegions(): void
    {
        // 使用原生SQL来处理重复数据，因为在迁移中不能直接使用模型
        $duplicates = DB::select("
            SELECT code, COUNT(*) as count 
            FROM regions 
            GROUP BY code 
            HAVING COUNT(*) > 1
        ");

        foreach ($duplicates as $duplicate) {
            // 获取该代码的所有地区，按ID排序，保留第一个
            $regions = DB::select("
                SELECT * FROM regions 
                WHERE code = ? 
                ORDER BY id ASC
            ", [$duplicate->code]);

            if (count($regions) <= 1) {
                continue;
            }

            $primaryRegion = $regions[0];
            
            // 合并名称（如果主记录名称为空）
            if (empty($primaryRegion->name)) {
                foreach ($regions as $region) {
                    if (!empty($region->name)) {
                        DB::update("
                            UPDATE regions SET name = ? WHERE id = ?
                        ", [$region->name, $primaryRegion->id]);
                        break;
                    }
                }
            }

            // 将其他记录的资产关联到主记录
            foreach ($regions as $i => $region) {
                if ($i === 0) continue; // 跳过主记录
                
                // 更新资产关联
                DB::update("
                    UPDATE assets SET region_id = ? WHERE region_id = ?
                ", [$primaryRegion->id, $region->id]);
                
                // 删除重复记录
                DB::delete("
                    DELETE FROM regions WHERE id = ?
                ", [$region->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 删除code的全局唯一约束
        try {
            Schema::table('regions', function (Blueprint $table) {
                $table->dropUnique(['code']);
            });
        } catch (\Exception $e) {
            // 约束可能不存在，忽略错误
        }

        // 重新添加provider_id列（如果不存在）
        if (!Schema::hasColumn('regions', 'provider_id')) {
            Schema::table('regions', function (Blueprint $table) {
                $table->foreignId('provider_id')->constrained()->cascadeOnDelete();
            });

            // 重新添加联合唯一索引
            Schema::table('regions', function (Blueprint $table) {
                $table->unique(['provider_id','code']);
            });
        }
    }
};
