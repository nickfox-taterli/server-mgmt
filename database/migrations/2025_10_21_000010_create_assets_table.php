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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['server','hosting','email','ip_blocks']);
            $table->string('name');                         // 主机名/服务别名/子网名
            $table->foreignId('provider_id')->nullable()->constrained('providers')->nullOnDelete();
            $table->foreignId('provider_account_id')->nullable()->constrained('provider_accounts')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->string('purpose')->nullable();          // 用途
            $table->text('notes')->nullable();
            $table->boolean('archived')->default(false);    // 归档
            $table->timestamps();
            $table->index(['type','provider_id','region_id']);
            
            // MySQL 8 可用全文索引；若 MariaDB 则注释掉这行
            if (config('database.default') === 'mysql') {
                $table->fullText(['name','purpose','notes']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
