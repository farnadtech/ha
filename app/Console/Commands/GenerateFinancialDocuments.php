<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\FinancialDocumentService;
use Illuminate\Console\Command;

class GenerateFinancialDocuments extends Command
{
    protected $signature = 'financial-documents:generate 
                            {--type=buyer_receipt : Document type (buyer_receipt, seller_settlement_report, platform_commission_invoice)}
                            {--order= : Specific order ID to generate for}
                            {--all : Generate for all completed orders}';

    protected $description = 'Generate financial documents from existing orders';

    public function handle(): int
    {
        $service = app(FinancialDocumentService::class);
        $type = $this->option('type');
        $orderId = $this->option('order');
        $all = $this->option('all');

        $query = Order::whereIn('status', ['delivered', 'completed'])
            ->with(['buyer', 'seller', 'items', 'items.listing']);

        if ($orderId) {
            $query->where('id', $orderId);
        }

        $orders = $query->get();

        if ($orders->isEmpty()) {
            $this->warn('هیچ سفارش تکمیل‌شده‌ای یافت نشد.');
            return 0;
        }

        $this->info("تعداد " . $orders->count() . " سفارش یافت شد.");

        $bar = $this->output->createProgressBar($orders->count());
        $bar->start();

        $created = 0;
        $skipped = 0;

        foreach ($orders as $order) {
            try {
                if ($type === 'buyer_receipt' || $all) {
                    $doc = $service->createBuyerReceipt($order);
                    if ($doc->wasRecentlyCreated) $created++;
                    else $skipped++;
                }

                if ($type === 'seller_settlement_report' || $all) {
                    $doc = $service->createSellerSettlementReport($order, true);
                    if ($doc->wasRecentlyCreated) $created++;
                    else $skipped++;
                }

                if ($type === 'platform_commission_invoice' || $all) {
                    $doc = $service->createCommissionInvoice($order);
                    if ($doc->wasRecentlyCreated) $created++;
                    else $skipped++;
                }
            } catch (\Exception $e) {
                $this->newLine();
                $this->error("خطا در سفارش #{$order->id}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ ایجاد شد: {$created} | ⏭️ رد شد (تکراری): {$skipped}");

        return 0;
    }
}
