<?php

namespace App\Services;

use App\Models\FinancialDocument;
use App\Models\FinancialLog;
use App\Models\Order;
use App\Models\AuctionParticipation;
use App\Models\Listing;
use App\Models\SiteSetting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Storage;

class FinancialDocumentService
{
    /**
     * Create buyer receipt after successful payment
     */
    public function createBuyerReceipt(Order $order): FinancialDocument
    {
        // Check if already exists
        $existing = FinancialDocument::where('order_id', $order->id)
            ->where('document_type', FinancialDocument::TYPE_BUYER_RECEIPT)
            ->first();

        if ($existing) {
            return $existing;
        }

        $buyer = $order->buyer;
        $seller = $order->seller;
        $item = $order->items->first();
        $listing = $item ? $item->listing : null;

        $metadata = [
            'order_number' => $order->order_number,
            'payment_date' => $order->payment_released_at ? $order->payment_released_at->toISOString() : now()->toISOString(),
            'payment_date_jalali' => $order->payment_released_at ? Jalalian::fromCarbon($order->payment_released_at)->format('Y/m/d H:i') : Jalalian::now()->format('Y/m/d H:i'),
            'order_date' => $order->payment_released_at ? Jalalian::fromCarbon($order->payment_released_at)->format('Y/m/d') : Jalalian::now()->format('Y/m/d'),
            'order_date_raw' => $order->payment_released_at ? $order->payment_released_at->toISOString() : now()->toISOString(),
            'buyer_name' => $buyer->name ?? '-',
            'buyer_email' => $buyer->email ?? '-',
            'buyer_mobile' => $buyer->phone ?? '-',
            'buyer_phone' => $buyer->phone ?? '-',
            'buyer_national_code' => $buyer->national_code ?? null,
            'seller_name' => $seller->name ?? '-',
            'seller_store_name' => ($seller->store && $seller->store->store_name) ? $seller->store->store_name : ($seller->name ?? '-'),
            'seller_phone' => $seller->phone ?? '-',
            'seller_national_code' => $seller->national_code ?? null,
            'seller_card_number' => $seller->seller_request_data['card_number'] ?? null,
            'seller_iban' => $seller->seller_request_data['iban'] ?? null,
            'listing_title' => $listing ? $listing->title : ($item ? 'آیتم سفارش' : '-'),
            'listing_category' => $listing && $listing->category ? $listing->category->name : '-',
            'listing_id' => $listing ? $listing->id : null,
            'auction_number' => $listing ? $listing->id : null,
            'item_price' => $item ? $item->price_snapshot : ($order->subtotal ?? 0),
            'shipping_cost' => $order->shipping_cost ?? 0,
            'discount' => 0,
            'total_paid' => $order->total ?? $order->subtotal,
            'payment_method' => 'درگاه آنلاین',
            'payment_tracking' => null,
            'order_status' => $order->status,
            'tracking_number' => $order->tracking_number,
            'legal_text' => 'این رسید صرفاً نشان‌دهنده ثبت سفارش و پرداخت وجه در پلتفرم حراجینو است. حراجینو مالک یا فروشنده کالا نیست و صرفاً بستر واسطه‌گری، برگزاری مزایده و مدیریت پرداخت را فراهم می‌کند. مسئولیت مالکیت، اصالت، کیفیت، سلامت، ارسال و تحویل کالا با فروشنده است.',
            // Snapshot company info
            'company_name' => SiteSetting::get('company_legal_name', 'حراجینو'),
            'company_national_id' => SiteSetting::get('company_national_id', ''),
            'company_address' => SiteSetting::get('company_address', ''),
            'company_phone' => SiteSetting::get('company_phone', ''),
            'company_website' => SiteSetting::get('company_website', url('/')),
            'logo_path' => SiteSetting::get('site_logo', ''),
            'stamp_path' => SiteSetting::get('digital_stamp_path', ''),
        ];

        $doc = FinancialDocument::create([
            'document_number' => FinancialDocument::generateDocumentNumber(FinancialDocument::TYPE_BUYER_RECEIPT),
            'document_type' => FinancialDocument::TYPE_BUYER_RECEIPT,
            'status' => FinancialDocument::STATUS_ISSUED,
            'user_id' => $order->buyer_id,
            'buyer_id' => $order->buyer_id,
            'seller_id' => $order->seller_id,
            'order_id' => $order->id,
            'listing_id' => $listing ? $listing->id : null,
            'auction_id' => $listing ? $listing->id : null,
            'subtotal_amount' => $order->subtotal ?? 0,
            'shipping_amount' => $order->shipping_cost ?? 0,
            'total_amount' => $order->total ?? $order->subtotal,
            'issued_at' => now(),
            'metadata' => $metadata,
            'created_by' => auth()->id() ?? $order->buyer_id,
        ]);

        FinancialLog::log('financial_document_created', $doc->created_by, $doc->total_amount, [
            'document_id' => $doc->id,
            'document_number' => $doc->document_number,
            'document_type' => $doc->document_type,
            'order_id' => $order->id,
        ]);

        return $doc;
    }

    /**
     * Create seller settlement report
     */
    public function createSellerSettlementReport(Order $order, bool $final = false): FinancialDocument
    {
        $existingType = $final ? FinancialDocument::TYPE_SELLER_SETTLEMENT_REPORT : null;

        // Check if already exists
        $query = FinancialDocument::where('order_id', $order->id)
            ->where('document_type', FinancialDocument::TYPE_SELLER_SETTLEMENT_REPORT);

        if (!$final) {
            $query->whereNull('metadata->is_final');
        }

        $existing = $query->first();
        if ($existing) {
            return $existing;
        }

        $buyer = $order->buyer;
        $seller = $order->seller;
        $item = $order->items->first();
        $listing = $item ? $item->listing : null;

        // Calculate commission
        $commissionService = app(CommissionService::class);
        $commissionAmount = $commissionService->calculateCommission($order->subtotal ?? 0, $listing ? $listing->category_id : null);
        $vatEnabled = SiteSetting::get('vat_enabled', false);
        $vatPercentage = (float) SiteSetting::get('vat_percentage', 9);
        $vatAmount = $vatEnabled ? (int)($commissionAmount * $vatPercentage / 100) : 0;
        $penalties = 0;
        $netPayable = ($order->subtotal ?? 0) - $commissionAmount - $vatAmount - $penalties + ($order->shipping_cost ?? 0);

        $metadata = [
            'order_number' => $order->order_number,
            'sale_date' => $order->payment_released_at ? Jalalian::fromCarbon($order->payment_released_at)->format('Y/m/d') : Jalalian::now()->format('Y/m/d'),
            'order_date' => $order->payment_released_at ? Jalalian::fromCarbon($order->payment_released_at)->format('Y/m/d') : Jalalian::now()->format('Y/m/d'),
            'order_date_raw' => $order->payment_released_at ? $order->payment_released_at->toISOString() : now()->toISOString(),
            'completion_date' => $order->status === 'completed' ? Jalalian::fromCarbon($order->updated_at)->format('Y/m/d') : null,
            'seller_name' => $seller->name ?? '-',
            'seller_store_name' => ($seller->store && $seller->store->store_name) ? $seller->store->store_name : ($seller->name ?? '-'),
            'seller_id' => $seller->id,
            'seller_phone' => $seller->phone ?? '-',
            'seller_national_code' => $seller->national_code ?? null,
            'seller_address' => $seller->address ?? null,
            'seller_card_number' => $seller->seller_request_data['card_number'] ?? null,
            'seller_iban' => $seller->seller_request_data['iban'] ?? null,
            'buyer_name' => $buyer->name ?? '-',
            'buyer_email' => $buyer->email ?? '-',
            'buyer_phone' => $buyer->phone ?? '-',
            'buyer_national_code' => $buyer->national_code ?? null,
            'listing_title' => $listing ? $listing->title : '-',
            'listing_id' => $listing ? $listing->id : null,
            'auction_number' => $listing ? $listing->id : null,
            'final_sale_price' => $order->subtotal ?? 0,
            'shipping_cost' => $order->shipping_cost ?? 0,
            'commission_percentage' => SiteSetting::get('commission_percentage', 5),
            'commission_rate' => SiteSetting::get('commission_percentage', 5),
            'is_final_settlement' => $final,
            'commission_amount' => $commissionAmount,
            'vat_amount' => $vatAmount,
            'penalties' => $penalties,
            'gross_sale_amount' => $order->subtotal ?? 0,
            'net_payable_to_seller' => max(0, $netPayable),
            'settlement_status' => $final ? 'ready' : 'pending',
            'settlement_date' => null,
            'settlement_tracking' => null,
            'is_final' => $final,
            'legal_text' => 'این گزارش صرفاً جهت اطلاع فروشنده از مبلغ فروش، کارمزد خدمات پلتفرم، کسورات و مبلغ قابل تسویه صادر شده است. حراجینو در این معامله نقش واسطه و ارائه‌دهنده خدمات پلتفرمی دارد و مالک کالا محسوب نمی‌شود.',
            // Snapshot
            'company_name' => SiteSetting::get('company_legal_name', 'حراجینو'),
            'company_national_id' => SiteSetting::get('company_national_id', ''),
            'logo_path' => SiteSetting::get('site_logo', ''),
            'stamp_path' => SiteSetting::get('digital_stamp_path', ''),
        ];

        $doc = FinancialDocument::create([
            'document_number' => FinancialDocument::generateDocumentNumber(FinancialDocument::TYPE_SELLER_SETTLEMENT_REPORT),
            'document_type' => FinancialDocument::TYPE_SELLER_SETTLEMENT_REPORT,
            'status' => FinancialDocument::STATUS_ISSUED,
            'user_id' => $order->seller_id,
            'buyer_id' => $order->buyer_id,
            'seller_id' => $order->seller_id,
            'order_id' => $order->id,
            'listing_id' => $listing ? $listing->id : null,
            'auction_id' => $listing ? $listing->id : null,
            'subtotal_amount' => $order->subtotal ?? 0,
            'commission_amount' => $commissionAmount,
            'vat_amount' => $vatAmount,
            'shipping_amount' => $order->shipping_cost ?? 0,
            'penalty_amount' => $penalties,
            'total_amount' => max(0, $netPayable),
            'issued_at' => now(),
            'metadata' => $metadata,
            'created_by' => auth()->id(),
        ]);

        FinancialLog::log('financial_document_created', $doc->created_by, $doc->total_amount, [
            'document_id' => $doc->id,
            'document_number' => $doc->document_number,
            'document_type' => $doc->document_type,
            'order_id' => $order->id,
        ]);

        return $doc;
    }

    /**
     * Create platform commission invoice
     */
    public function createCommissionInvoice(Order $order): FinancialDocument
    {
        $existing = FinancialDocument::where('order_id', $order->id)
            ->where('document_type', FinancialDocument::TYPE_PLATFORM_COMMISSION_INVOICE)
            ->first();

        if ($existing) {
            return $existing;
        }

        $seller = $order->seller;
        $buyer = $order->buyer;
        $item = $order->items->first();
        $listing = $item ? $item->listing : null;

        $commissionService = app(CommissionService::class);
        $commissionAmount = $commissionService->calculateCommission($order->subtotal ?? 0, $listing ? $listing->category_id : null);
        $vatEnabled = SiteSetting::get('vat_enabled', false);
        $vatPercentage = (float) SiteSetting::get('vat_percentage', 9);
        $vatAmount = $vatEnabled ? (int)($commissionAmount * $vatPercentage / 100) : 0;
        $commissionDiscount = 0;
        $totalInvoice = $commissionAmount + $vatAmount - $commissionDiscount;

        $metadata = [
            'order_number' => $order->order_number,
            'order_finalized_date' => $order->payment_released_at ? Jalalian::fromCarbon($order->payment_released_at)->format('Y/m/d') : Jalalian::now()->format('Y/m/d'),
            'order_date' => $order->payment_released_at ? Jalalian::fromCarbon($order->payment_released_at)->format('Y/m/d') : Jalalian::now()->format('Y/m/d'),
            'order_date_raw' => $order->payment_released_at ? $order->payment_released_at->toISOString() : now()->toISOString(),
            'buyer_name' => $buyer->name ?? '-',
            'buyer_email' => $buyer->email ?? '-',
            'buyer_phone' => $buyer->phone ?? '-',
            'buyer_national_code' => $buyer->national_code ?? null,
            'company_name' => SiteSetting::get('company_legal_name', 'حراجینو'),
            'company_national_id' => SiteSetting::get('company_national_id', ''),
            'company_economic_code' => SiteSetting::get('company_economic_code', ''),
            'company_postal_code' => SiteSetting::get('company_postal_code', ''),
            'company_address' => SiteSetting::get('company_address', ''),
            'company_phone' => SiteSetting::get('company_phone', ''),
            'company_website' => SiteSetting::get('company_website', url('/')),
            'seller_name' => $seller->name ?? '-',
            'seller_store_name' => ($seller->store && $seller->store->store_name) ? $seller->store->store_name : ($seller->name ?? '-'),
            'seller_national_code' => $seller->national_code ?? null,
            'seller_phone' => $seller->phone ?? '-',
            'seller_address' => $seller->address ?? '-',
            'listing_id' => $listing ? $listing->id : null,
            'auction_number' => $listing ? $listing->id : null,
            'listing_title' => $listing ? $listing->title : '-',
            'total_transaction_amount' => $order->total ?? $order->subtotal,
            'commission_percentage' => SiteSetting::get('commission_percentage', 5),
            'commission_rate' => SiteSetting::get('commission_percentage', 5),
            'commission_amount' => $commissionAmount,
            'commission_discount' => $commissionDiscount,
            'vat_amount' => $vatAmount,
            'total_invoice_amount' => $totalInvoice,
            'invoice_status' => 'issued',
            'invoice_version' => 1,
            'row_description' => 'کارمزد خدمات پلتفرم حراجینو بابت فروش موفق سفارش شماره ' . $order->order_number,
            'legal_text' => 'این صورت‌حساب صرفاً بابت کارمزد خدمات پلتفرمی، واسطه‌گری و برگزاری مزایده آنلاین توسط حراجینو صادر شده است و به‌منزله فروش کالا توسط حراجینو نیست. فروشنده کالا، شخص یا فروشگاه درج‌شده در اطلاعات سفارش است.',
            'logo_path' => SiteSetting::get('site_logo', ''),
            'stamp_path' => SiteSetting::get('digital_stamp_path', ''),
        ];

        $doc = FinancialDocument::create([
            'document_number' => FinancialDocument::generateDocumentNumber(FinancialDocument::TYPE_PLATFORM_COMMISSION_INVOICE),
            'document_type' => FinancialDocument::TYPE_PLATFORM_COMMISSION_INVOICE,
            'status' => FinancialDocument::STATUS_ISSUED,
            'user_id' => $order->seller_id,
            'buyer_id' => $order->buyer_id,
            'seller_id' => $order->seller_id,
            'order_id' => $order->id,
            'listing_id' => $listing ? $listing->id : null,
            'auction_id' => $listing ? $listing->id : null,
            'subtotal_amount' => $order->subtotal ?? 0,
            'commission_amount' => $commissionAmount,
            'vat_amount' => $vatAmount,
            'total_amount' => $totalInvoice,
            'issued_at' => now(),
            'metadata' => $metadata,
            'created_by' => auth()->id(),
        ]);

        FinancialLog::log('financial_document_created', $doc->created_by, $doc->total_amount, [
            'document_id' => $doc->id,
            'document_number' => $doc->document_number,
            'document_type' => $doc->document_type,
            'order_id' => $order->id,
        ]);

        return $doc;
    }

    /**
     * Create penalty/deposit forfeiture receipt
     */
    public function createPenaltyReceipt(AuctionParticipation $participation, string $reason = ''): FinancialDocument
    {
        $existing = FinancialDocument::where('document_type', FinancialDocument::TYPE_PENALTY_RECEIPT)
            ->where('wallet_transaction_id', $participation->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $user = $participation->user;
        $listing = $participation->listing;

        $metadata = [
            'user_name' => $user->name ?? '-',
            'user_email' => $user->email ?? '-',
            'user_phone' => $user->phone ?? '-',
            'user_national_code' => $user->national_code ?? null,
            'listing_id' => $listing ? $listing->id : null,
            'auction_number' => $listing ? $listing->id : null,
            'listing_title' => $listing ? $listing->title : '-',
            'initial_deposit_amount' => $participation->deposit_amount,
            'forfeited_amount' => $participation->deposit_amount,
            'forfeit_reason' => $reason ?: 'عدم تکمیل معامله توسط برنده مزایده در مهلت مقرر',
            'win_date' => $listing && $listing->current_winner_id == $user->id ? Jalalian::fromCarbon($listing->updated_at)->format('Y/m/d') : null,
            'payment_deadline' => Jalalian::now()->addDays((int)SiteSetting::get('auction_finalize_deadline_hours', 24) / 24)->format('Y/m/d'),
            'previous_deposit_status' => 'frozen',
            'new_deposit_status' => 'forfeited',
            'legal_text' => 'این مبلغ طبق شرایط استفاده از خدمات و قوانین مزایده حراجینو، به دلیل عدم تکمیل معامله توسط برنده مزایده در مهلت مقرر، به‌عنوان خسارت قراردادی / وجه التزام ضبط گردیده است. این رسید مربوط به فروش کالا یا ارائه مستقیم کالا توسط حراجینو نیست.',
            // Snapshot
            'company_name' => SiteSetting::get('company_legal_name', 'حراجینو'),
            'company_national_id' => SiteSetting::get('company_national_id', ''),
            'logo_path' => SiteSetting::get('site_logo', ''),
            'stamp_path' => SiteSetting::get('digital_stamp_path', ''),
        ];

        $doc = FinancialDocument::create([
            'document_number' => FinancialDocument::generateDocumentNumber(FinancialDocument::TYPE_PENALTY_RECEIPT),
            'document_type' => FinancialDocument::TYPE_PENALTY_RECEIPT,
            'status' => FinancialDocument::STATUS_ISSUED,
            'user_id' => $participation->user_id,
            'listing_id' => $participation->listing_id,
            'auction_id' => $participation->listing_id,
            'penalty_amount' => $participation->deposit_amount,
            'total_amount' => $participation->deposit_amount,
            'issued_at' => now(),
            'metadata' => $metadata,
            'created_by' => auth()->id(),
        ]);

        FinancialLog::log('financial_document_created', $doc->created_by, $doc->total_amount, [
            'document_id' => $doc->id,
            'document_number' => $doc->document_number,
            'document_type' => $doc->document_type,
            'participation_id' => $participation->id,
        ]);

        return $doc;
    }

    /**
     * Generate PDF for a document using mPDF (full RTL support)
     */
    public function generatePdf(FinancialDocument $document): string
    {
        // Always delete old PDF to ensure template changes take effect
        if ($document->pdf_path && Storage::disk('local')->exists($document->pdf_path)) {
            Storage::disk('local')->delete($document->pdf_path);
        }

        $viewName = match ($document->document_type) {
            FinancialDocument::TYPE_BUYER_RECEIPT => 'financial-documents.pdf.buyer-receipt',
            FinancialDocument::TYPE_SELLER_SETTLEMENT_REPORT => 'financial-documents.pdf.seller-settlement',
            FinancialDocument::TYPE_PLATFORM_COMMISSION_INVOICE => 'financial-documents.pdf.commission-invoice',
            FinancialDocument::TYPE_PENALTY_RECEIPT => 'financial-documents.pdf.penalty-receipt',
            default => 'financial-documents.pdf.buyer-receipt',
        };

        // Check if stamp should be shown for this document type
        $showStamp = $this->shouldShowStamp($document->document_type);
        $stampSettings = $this->getStampSettings();

        // Build settings array for PDF views
        $settings = [
            'company_legal_name' => SiteSetting::get('company_legal_name', 'حراجینو'),
            'company_national_id' => SiteSetting::get('company_national_id', ''),
            'company_registration_number' => SiteSetting::get('company_registration_number', ''),
            'company_economic_code' => SiteSetting::get('company_economic_code', ''),
            'company_phone' => SiteSetting::get('company_phone', ''),
            'company_email' => SiteSetting::get('company_email', ''),
            'company_website' => SiteSetting::get('company_website', ''),
            'company_address' => SiteSetting::get('company_address', ''),
            'logo_path' => SiteSetting::get('site_logo', ''),
            'stamp_opacity' => $stampSettings['opacity'] ?? 70,
        ];

        // Stamp path for PDF
        $stampPath = null;
        if ($showStamp) {
            $storedStampPath = SiteSetting::get('digital_stamp_path', '');
            if ($storedStampPath && Storage::disk('local')->exists($storedStampPath)) {
                $stampPath = storage_path('app/' . $storedStampPath);
            }
        }

        // Render the Blade view to HTML
        $html = view($viewName, [
            'document' => $document,
            'metadata' => $document->metadata ?? [],
            'settings' => $settings,
            'showStamp' => $showStamp,
            'stampSettings' => $stampSettings,
            'stampPath' => $stampPath,
        ])->render();

        // Build mPDF config - XB Riyaz is a built-in mPDF font with full GSUB
        // support for Persian/Arabic text shaping (letter joining)
        $mpdfConfig = [
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font_size' => 13,
            'default_font' => 'xbriyaz',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 16,
            'margin_bottom' => 16,
            'orientation' => 'P',
        ];
        
        // Create mPDF instance with RTL support
        $mpdf = new \Mpdf\Mpdf($mpdfConfig);

        // Set RTL direction
        $mpdf->SetDirectionality('rtl');

        // Write HTML to PDF
        $mpdf->WriteHTML($html);

        // Store PDF
        $filename = sprintf(
            'financial-documents/%s/%s.pdf',
            $document->document_type,
            $document->document_number
        );

        Storage::disk('local')->put($filename, $mpdf->Output('', 'S'));

        $document->update(['pdf_path' => $filename]);

        return $filename;
    }

    /**
     * Download PDF
     */
    public function downloadPdf(FinancialDocument $document)
    {
        if (!$document->pdf_path || !Storage::disk('local')->exists($document->pdf_path)) {
            $this->generatePdf($document);
        }

        $filename = sprintf('%s.pdf', $document->document_number);

        return Storage::disk('local')->download($document->pdf_path, $filename);
    }

    /**
     * Stream PDF for viewing
     */
    public function streamPdf(FinancialDocument $document)
    {
        // Always regenerate to ensure latest template is used
        $this->generatePdf($document);

        return response()->file(storage_path('app/' . $document->pdf_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $document->document_number . '.pdf"',
        ]);
    }

    /**
     * Check if stamp should be shown for document type
     */
    protected function shouldShowStamp(string $documentType): bool
    {
        $stampEnabled = SiteSetting::get('digital_stamp_enabled', false);
        if (!$stampEnabled) {
            return false;
        }

        $typeSetting = SiteSetting::get('digital_stamp_on_' . $documentType, null);
        if ($typeSetting !== null) {
            return (bool) $typeSetting;
        }

        // Default: show on all except buyer receipt (unless explicitly enabled)
        return $documentType !== FinancialDocument::TYPE_BUYER_RECEIPT;
    }

    /**
     * Get stamp display settings
     */
    protected function getStampSettings(): array
    {
        return [
            'position' => SiteSetting::get('digital_stamp_position', 'bottom-right'),
            'size' => SiteSetting::get('digital_stamp_size', 'medium'),
            'opacity' => SiteSetting::get('digital_stamp_opacity', 70),
            'show_logo' => SiteSetting::get('digital_stamp_show_logo', true),
        ];
    }

    /**
     * Export documents to CSV
     */
    public function exportToCsv(array $filters): string
    {
        $query = FinancialDocument::query();
        $this->applyFilters($query, $filters);

        $documents = $query->orderBy('created_at', 'desc')->get();

        $bom = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        $output = fopen('php://temp', 'r+');
        fwrite($output, $bom);
        fputcsv($output, [
            'شماره سند', 'تاریخ', 'نوع سند', 'نام طرف حساب', 'مبلغ کمیسیون',
            'مالیات ارزش افزوده', 'جریمه', 'مبلغ کل', 'شماره سفارش', 'وضعیت'
        ], ',');

        foreach ($documents as $doc) {
            $counterpartName = '';
            if ($doc->document_type === FinancialDocument::TYPE_BUYER_RECEIPT) {
                $counterpartName = $doc->buyer ? $doc->buyer->name : ($doc->metadata['buyer_name'] ?? '-');
            } else {
                $counterpartName = $doc->seller ? $doc->seller->name : ($doc->metadata['seller_name'] ?? '-');
            }

            fputcsv($output, [
                $doc->document_number,
                $doc->issued_at_jalali,
                $doc->type_label,
                $counterpartName,
                $doc->commission_amount,
                $doc->vat_amount,
                $doc->penalty_amount,
                $doc->total_amount,
                $doc->metadata['order_number'] ?? '-',
                $doc->status_label,
            ], ',');
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    /**
     * Apply filters to query
     */
    public function applyFilters($query, array $filters): void
    {
        if (!empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['from_date'])) {
            $query->whereDate('issued_at', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate('issued_at', '<=', $filters['to_date']);
        }
        if (!empty($filters['order_number'])) {
            $query->whereHas('order', function ($q) use ($filters) {
                $q->where('order_number', 'LIKE', '%' . $filters['order_number'] . '%');
            });
        }
        if (!empty($filters['buyer_name'])) {
            $query->whereHas('buyer', function ($q) use ($filters) {
                $q->where('name', 'LIKE', '%' . $filters['buyer_name'] . '%')
                  ->orWhere('phone', 'LIKE', '%' . $filters['buyer_name'] . '%');
            });
        }
        if (!empty($filters['seller_name'])) {
            $query->whereHas('seller', function ($q) use ($filters) {
                $q->where('name', 'LIKE', '%' . $filters['seller_name'] . '%')
                  ->orWhere('phone', 'LIKE', '%' . $filters['seller_name'] . '%');
            });
        }
        if (isset($filters['min_amount']) && $filters['min_amount'] !== '') {
            $query->where('total_amount', '>=', (int)$filters['min_amount']);
        }
        if (isset($filters['max_amount']) && $filters['max_amount'] !== '') {
            $query->where('total_amount', '<=', (int)$filters['max_amount']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('document_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('buyer', fn($q2) => $q2->where('name', 'LIKE', "%{$search}%")->orWhere('phone', 'LIKE', "%{$search}%"))
                  ->orWhereHas('seller', fn($q2) => $q2->where('name', 'LIKE', "%{$search}%")->orWhere('phone', 'LIKE', "%{$search}%"));
            });
        }
    }
}
