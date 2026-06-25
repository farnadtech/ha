<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->unique();
            $table->string('document_type'); // buyer_receipt, seller_settlement_report, platform_commission_invoice, penalty_receipt
            $table->string('status')->default('issued'); // issued, paid, deducted, void, corrected
            $table->unsignedBigInteger('user_id')->nullable(); // target user (buyer or seller)
            $table->unsignedBigInteger('buyer_id')->nullable();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('auction_id')->nullable(); // listing_id for auction
            $table->unsignedBigInteger('listing_id')->nullable();
            $table->unsignedBigInteger('wallet_transaction_id')->nullable();
            $table->unsignedBigInteger('payment_transaction_id')->nullable();
            $table->unsignedBigInteger('settlement_id')->nullable();
            $table->bigInteger('subtotal_amount')->default(0);
            $table->bigInteger('commission_amount')->default(0);
            $table->bigInteger('vat_amount')->default(0);
            $table->bigInteger('shipping_amount')->default(0);
            $table->bigInteger('penalty_amount')->default(0);
            $table->bigInteger('total_amount')->default(0);
            $table->string('currency', 10)->default('IRR');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->unsignedBigInteger('corrected_from_id')->nullable();
            $table->string('pdf_path')->nullable();
            $table->json('metadata')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index(['document_type', 'status']);
            $table->index(['user_id', 'document_type']);
            $table->index(['order_id']);
            $table->index(['buyer_id']);
            $table->index(['seller_id']);
            $table->index(['issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_documents');
    }
};
