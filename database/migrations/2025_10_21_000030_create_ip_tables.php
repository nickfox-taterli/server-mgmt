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
        // IP地址表
        Schema::create('ip_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->enum('version', [4, 6]);
            $table->string('address');                      // IP地址
            $table->string('gateway')->nullable();          // 网关
            $table->string('netmask')->nullable();          // 子网掩码 (IPv4)
            $table->string('cidr')->nullable();             // CIDR表示法
            $table->boolean('is_primary')->default(false);  // 是否主IP
            $table->string('purpose')->nullable();          // 用途
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['asset_id', 'address', 'version']);
            $table->index(['version', 'address']);
        });

        // IP子网表
        Schema::create('ip_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->enum('version', [4, 6]);
            $table->string('cidr');                         // 例: 203.0.113.0/24 或 2a12:abcd::/48
            $table->foreignId('routed_via_asset_id')->nullable()->constrained('assets')->nullOnDelete(); // 路由出口
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['asset_id','cidr']);
            $table->index(['version', 'cidr']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_blocks');
        Schema::dropIfExists('ip_addresses');
    }
};
