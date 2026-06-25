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
        Schema::create('kyc_fields', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // Persian label like "تصویر کارت ملی"
            $table->string('field_key')->unique(); // English key like "national_card_image"
            $table->enum('field_type', ['text', 'number', 'textarea', 'file', 'image', 'date']);
            $table->boolean('is_required')->default(false);
            $table->text('description')->nullable(); // Helper text for users
            $table->string('validation_rules')->nullable(); // Laravel validation rules
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_fields');
    }
};
