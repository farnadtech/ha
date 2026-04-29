<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_queue', function (Blueprint $table) {
            $table->id();
            $table->string('event_key');
            $table->bigInteger('user_id')->unsigned();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->enum('type', ['sms', 'email']); // نوع نوتیفیکیشن
            $table->json('data'); // داده‌های نوتیفیکیشن
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->integer('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index('event_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_queue');
    }
};
