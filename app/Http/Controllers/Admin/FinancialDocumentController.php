<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialDocument;
use App\Models\FinancialLog;
use App\Services\FinancialDocumentService;
use Illuminate\Http\Request;

class FinancialDocumentController extends Controller
{
    public function __construct(
        protected FinancialDocumentService $documentService
    ) {}

    /**
     * List all financial documents with filters
     */
    public function index(Request $request)
    {
        $query = FinancialDocument::with(['buyer', 'seller', 'order']);

        $this->documentService->applyFilters($query, $request->only([
            'document_type', 'status', 'from_date', 'to_date',
            'order_number', 'buyer_name', 'seller_name',
            'min_amount', 'max_amount', 'search'
        ]));

        $documents = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total' => FinancialDocument::count(),
            'buyer_receipts' => FinancialDocument::ofType(FinancialDocument::TYPE_BUYER_RECEIPT)->count(),
            'settlement_reports' => FinancialDocument::ofType(FinancialDocument::TYPE_SELLER_SETTLEMENT_REPORT)->count(),
            'commission_invoices' => FinancialDocument::ofType(FinancialDocument::TYPE_PLATFORM_COMMISSION_INVOICE)->count(),
            'penalty_receipts' => FinancialDocument::ofType(FinancialDocument::TYPE_PENALTY_RECEIPT)->count(),
            'total_revenue' => FinancialDocument::ofType(FinancialDocument::TYPE_PLATFORM_COMMISSION_INVOICE)->notVoid()->sum('total_amount'),
            'total_penalties' => FinancialDocument::ofType(FinancialDocument::TYPE_PENALTY_RECEIPT)->notVoid()->sum('total_amount'),
        ];

        return view('admin.financial-documents.index', compact('documents', 'stats'));
    }

    /**
     * Show a single document
     */
    public function show(FinancialDocument $document)
    {
        $document->load(['buyer', 'seller', 'order', 'order.items', 'order.items.listing', 'listing']);

        FinancialLog::log('financial_document_viewed', auth()->id(), null, [
            'document_id' => $document->id,
            'document_number' => $document->document_number,
        ]);

        return view('admin.financial-documents.show', compact('document'));
    }

    /**
     * Download PDF
     */
    public function downloadPdf(FinancialDocument $document)
    {
        FinancialLog::log('financial_document_downloaded', auth()->id(), null, [
            'document_id' => $document->id,
            'document_number' => $document->document_number,
        ]);

        return $this->documentService->downloadPdf($document);
    }

    /**
     * Stream PDF for preview
     */
    public function previewPdf(FinancialDocument $document)
    {
        // Always regenerate to ensure latest template is used
        $this->documentService->generatePdf($document);

        $pdfPath = storage_path('app/' . $document->pdf_path);
        
        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $document->document_number . '.pdf"',
        ]);
    }

    /**
     * Regenerate PDF
     */
    public function regeneratePdf(FinancialDocument $document)
    {
        // Delete old PDF file first
        if ($document->pdf_path && \Storage::disk('local')->exists($document->pdf_path)) {
            \Storage::disk('local')->delete($document->pdf_path);
        }
        
        // Clear pdf_path from database
        $document->update(['pdf_path' => null]);
        
        // Generate new PDF
        $this->documentService->generatePdf($document);

        FinancialLog::log('financial_document_pdf_regenerated', auth()->id(), null, [
            'document_id' => $document->id,
            'document_number' => $document->document_number,
        ]);

        return back()->with('success', 'PDF با موفقیت بازتولید شد.');
    }

    /**
     * Void a document
     */
    public function void(Request $request, FinancialDocument $document)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if ($document->isVoid()) {
            return back()->with('error', 'این سند قبلاً باطل شده است.');
        }

        $document->void();

        FinancialLog::log('financial_document_voided', auth()->id(), $document->total_amount, [
            'document_id' => $document->id,
            'document_number' => $document->document_number,
            'reason' => $request->reason,
        ]);

        return back()->with('success', 'سند با موفقیت باطل شد.');
    }

    /**
     * Export to CSV
     */
    public function export(Request $request)
    {
        $csv = $this->documentService->exportToCsv($request->only([
            'document_type', 'status', 'from_date', 'to_date',
            'order_number', 'buyer_name', 'seller_name',
            'min_amount', 'max_amount', 'search'
        ]));

        $filename = sprintf('financial-documents-%s.csv', now()->format('Y-m-d-His'));

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Bulk download PDFs
     */
    public function bulkDownload(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|max:50',
            'ids.*' => 'integer|exists:financial_documents,id',
        ]);

        $documents = FinancialDocument::whereIn('id', $request->ids)->get();

        foreach ($documents as $doc) {
            $this->documentService->generatePdf($doc);
        }

        return back()->with('success', 'فایل‌های PDF آماده دانلود هستند.');
    }

    /**
     * Filtered list by document type
     */
    public function byType(Request $request, string $type)
    {
        $request->merge(['document_type' => $type]);
        return $this->index($request);
    }

    /**
     * Generate financial documents from existing completed orders
     */
    public function generate()
    {
        $orders = \App\Models\Order::whereIn('status', ['delivered', 'completed'])
            ->with(['buyer', 'seller', 'items', 'items.listing'])
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($orders as $order) {
            try {
                $doc = $this->documentService->createBuyerReceipt($order);
                $doc->wasRecentlyCreated ? $created++ : $skipped++;

                $doc2 = $this->documentService->createSellerSettlementReport($order, true);
                $doc2->wasRecentlyCreated ? $created++ : $skipped++;

                $doc3 = $this->documentService->createCommissionInvoice($order);
                $doc3->wasRecentlyCreated ? $created++ : $skipped++;
            } catch (\Exception $e) {
                // Skip orders that cause errors
            }
        }

        FinancialLog::log('financial_documents_generated', auth()->id(), null, [
            'created' => $created,
            'skipped' => $skipped,
            'total_orders' => $orders->count(),
        ]);

        return back()->with('success', "اسناد مالی ایجاد شد: {$created} | رد شده (تکراری): {$skipped}");
    }
}
