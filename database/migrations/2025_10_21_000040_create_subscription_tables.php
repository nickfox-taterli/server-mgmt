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
        // 订阅表
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->string('currency', 8)->default('CNY');  // 币种
            $table->unsignedBigInteger('price_cents');      // 本周期价格（单位: 分）
            $table->enum('billing_period', ['monthly','yearly','daily','hourly','one_time'])->default('yearly');
            $table->unsignedTinyInteger('period_count')->default(1); // 如 3 months => monthly+3
            $table->date('start_date')->nullable();
            $table->date('next_due_date')->nullable();
            $table->boolean('auto_renew')->default(true);   // 是否续费
            $table->enum('decision',['undecided','renew','cancel'])->default('undecided');
            $table->unsignedInteger('notify_mask')->default(0); // 已提醒位图 (1=30天,2=7天,4=1天,8=过期)
            
            $table->timestamps();
            
            // 索引
            $table->index(['next_due_date']);
            $table->index(['auto_renew','decision']);
        });

        // 续费日志表
        Schema::create('renewal_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->cascadeOnDelete();
            $table->string('action');       // notified_30d/notified_7d/renewed/canceled 等
            $table->text('detail')->nullable();
            $table->timestamps();
            $table->index(['subscription_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renewal_logs');
        Schema::dropIfExists('subscriptions');
    }
};
