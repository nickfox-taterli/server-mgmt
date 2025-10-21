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
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();               // 如: Vultr, Hetzner, TencentCloud
            $table->string('website')->nullable();
            $table->timestamps();
        });

        Schema::create('provider_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained()->cascadeOnDelete();
            $table->string('account_name');                 // 账号标识（登录邮箱/别名），不存密码
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['provider_id','account_name']);
        });

        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained()->cascadeOnDelete();
            $table->string('code');                         // 如: us-west-1, hel1, hk
            $table->string('name')->nullable();             // 展示用
            $table->timestamps();
            $table->unique(['provider_id','code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regions');
        Schema::dropIfExists('provider_accounts');
        Schema::dropIfExists('providers');
    }
};
