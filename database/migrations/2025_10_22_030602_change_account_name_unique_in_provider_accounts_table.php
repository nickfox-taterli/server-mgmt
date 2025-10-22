<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provider_accounts', function (Blueprint $table) {
            // 删除复合唯一约束
            if (Schema::hasIndex('provider_accounts', 'provider_accounts_provider_id_account_name_unique')) {
                $table->dropUnique('provider_accounts_provider_id_account_name_unique');
            }
            
            // 恢复全局唯一约束
            if (!Schema::hasIndex('provider_accounts', 'provider_accounts_account_name_unique')) {
                $table->unique('account_name');
            }
        });
    }
};
