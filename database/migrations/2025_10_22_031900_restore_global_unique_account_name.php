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
        // 首先检查是否有重复的 account_name
        $duplicates = DB::select("
            SELECT account_name, COUNT(*) as count 
            FROM provider_accounts 
            GROUP BY account_name 
            HAVING COUNT(*) > 1
        ");
        
        if (!empty($duplicates)) {
            throw new Exception('存在重复的 account_name，请先清理重复数据');
        }
        
        Schema::table('provider_accounts', function (Blueprint $table) {
            // 恢复全局唯一约束
            if (!Schema::hasIndex('provider_accounts', 'provider_accounts_account_name_unique')) {
                $table->unique('account_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provider_accounts', function (Blueprint $table) {
            // 检查并删除可能存在的全局唯一约束
            if (Schema::hasIndex('provider_accounts', 'provider_accounts_account_name_unique')) {
                $table->dropUnique('provider_accounts_account_name_unique');
            }
            
            // 检查是否已经存在复合唯一约束，如果不存在则添加
            if (!Schema::hasIndex('provider_accounts', 'provider_accounts_provider_id_account_name_unique')) {
                $table->unique(['provider_id', 'account_name']);
            }
        });
    }
};
