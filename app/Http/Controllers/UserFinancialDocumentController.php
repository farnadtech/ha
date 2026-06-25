<?php

namespace App\Http\Controllers;

use App\Models\FinancialDocument;
use App\Services\FinancialDocumentService;
use Illuminate\Http\Request;

class UserFinancialDocumentController extends Controller
{
    public function __construct(
        protected FinancialDocumentService $documentService
    ) {}

    /**
     * List documents for the authenticated user
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = FinancialDocument::where(function ($q) use ($user) {
            $q->where('buyer_id', $user->id)
              ->orWhere('seller_id', $user->id)
              ->orWhere('user_id', $user->id);
        });

        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('document_number', 'LIKE', "%{$search}%");
            });
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('financial-documents.user.index', compact('documents'));
    }

    /**
     * Show a single document (with access check)
     */
    public function show(FinancialDocument $document)
    {
        $this->authorizeAccess($document);

        $document->load(['buyer', 'seller', 'order', 'order.items', 'order.items.listing', 'listing']);

        return view('financial-documents.user.show', compact('document'));
    }

    /**
     * Download PDF (with access check)
     */
    public function downloadPdf(FinancialDocument $document)
    {
        $this->authorizeAccess($document);

        return $this->documentService->downloadPdf($document);
    }

    /**
     * Preview PDF inline
     */
    public function previewPdf(FinancialDocument $document)
    {
        $this->authorizeAccess($document);

        return $this->documentService->streamPdf($document);
    }

    /**
     * Check if the current user can access this document
     */
    protected function authorizeAccess(FinancialDocument $document): void
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isStaff()) {
            return;
        }

        $canAccess = in_array($user->id, [
            $document->user_id,
            $document->buyer_id,
            $document->seller_id,
        ]);

        if (!$canAccess) {
            abort(403, 'شما دسترسی به این سند ندارید.');
        }
    }
}
