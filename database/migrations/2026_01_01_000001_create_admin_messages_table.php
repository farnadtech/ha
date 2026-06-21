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
        Schema::create('admin_messages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->enum('target_audience', ['all', 'buyers', 'sellers'])->default('all');
            $table->enum('priority', ['low', 'normal', 'high'])->default('normal');
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['target_audience', 'is_active']);
            $table->index('expires_at');
        });
        
        // جدول برای ردیابی پیام‌های خوانده شده
        Schema::create('admin_message_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained('admin_messages')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->unique(['message_id', 'user_id']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_message_reads');
        Schema::dropIfExists('admin_messages');
    }
};
