<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycRequest;
use App\Models\KycField;
use Illuminate\Http\Request;

class KycRequestController extends Controller
{
    /**
     * Display a listing of KYC requests
     */
    public function index(Request $request)
    {
        $query = KycRequest::with(['user', 'reviewer']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by user search
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Filter by date
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.kyc-requests.index', compact('requests'));
    }

    /**
     * Display the specified KYC request
     */
    public function show(KycRequest $kycRequest)
    {
        $kycRequest->load(['user', 'reviewer', 'files']);
        
        // Get active KYC fields to render submitted data
        $fields = KycField::active()->ordered()->get();

        return view('admin.kyc-requests.show', compact('kycRequest', 'fields'));
    }

    /**
     * Approve the specified KYC request
     */
    public function approve(KycRequest $kycRequest)
    {
        $kycRequest->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.kyc-requests.show', $kycRequest)
            ->with('success', 'درخواست احراز هویت با موفقیت تایید شد.');
    }

    /**
     * Reject the specified KYC request
     */
    public function reject(Request $request, KycRequest $kycRequest)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:1000',
        ]);

        $kycRequest->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.kyc-requests.index')
            ->with('success', 'درخواست احراز هویت رد شد.');
    }
}
