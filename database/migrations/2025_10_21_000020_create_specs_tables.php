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
        // 服务器规格
        Schema::create('server_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->unsignedSmallInteger('vcpu')->nullable();
            $table->unsignedInteger('ram_mb')->nullable();
            $table->unsignedInteger('disk_gb')->nullable();
            $table->unsignedInteger('bandwidth_gb')->nullable();
            $table->unsignedInteger('port_mbps')->nullable();
            $table->timestamps();
            $table->unique('asset_id');
        });

        // 虚拟主机规格
        Schema::create('hosting_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->unsignedInteger('disk_mb')->nullable();
            $table->unsignedInteger('bandwidth_gb')->nullable();
            $table->string('panel')->nullable();            // cPanel/Plesk/宝塔/自研等
            $table->json('domains')->nullable();            // 绑定域名列表
            $table->timestamps();
            $table->unique('asset_id');
        });

        // 邮箱服务规格
        Schema::create('email_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->unsignedInteger('mailbox_quota_mb')->nullable();
            $table->json('domains')->nullable();
            $table->timestamps();
            $table->unique('asset_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_specs');
        Schema::dropIfExists('hosting_specs');
        Schema::dropIfExists('server_specs');
    }
};
