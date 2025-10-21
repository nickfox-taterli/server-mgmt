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
        // 标签表
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();               // 标签名称
            $table->string('color', 7)->default('#6B7280'); // 标签颜色 (HEX)
            $table->text('description')->nullable();        // 标签描述
            $table->timestamps();
            $table->index('name');
        });

        // 资产标签关联表 (多对多关系)
        Schema::create('asset_tags', function (Blueprint $table) {
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->timestamps();
            
            // 复合唯一索引，确保同一资产不会重复添加同一标签
            $table->primary(['asset_id', 'tag_id']);
            $table->index('asset_id');
            $table->index('tag_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_tags');
        Schema::dropIfExists('tags');
    }
};
