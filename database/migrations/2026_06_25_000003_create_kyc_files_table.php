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
        Schema::create('kyc_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kyc_request_id')->constrained('kyc_requests')->onDelete('cascade');
            $table->string('field_key'); // Which field this file belongs to
            $table->string('file_path'); // Stored in storage/app/kyc-documents/
            $table->string('original_filename');
            $table->timestamps();
            
            $table->index('kyc_request_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_files');
    }
};
