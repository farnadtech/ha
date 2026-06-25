<?php

namespace App\Http\Controllers;

use App\Models\KycField;
use App\Models\KycRequest;
use App\Models\KycFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KycController extends Controller
{
    /**
     * Show KYC submission form or status
     */
    public function show()
    {
        $user = auth()->user();
        $latestKyc = $user->getLatestKycRequest();

        // If no KYC requests or latest is rejected, show form
        if (!$latestKyc || $latestKyc->status === 'rejected') {
            $fields = KycField::active()->ordered()->get();
            
            return view('kyc.show', [
                'fields' => $fields,
                'latestKyc' => $latestKyc,
                'mode' => 'form',
            ]);
        }

        // If pending or approved, show status
        return view('kyc.show', [
            'fields' => collect(),
            'latestKyc' => $latestKyc,
            'mode' => $latestKyc->status === 'approved' ? 'approved' : 'pending',
        ]);
    }

    /**
     * Store a new KYC request
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Check if user already has pending request
        $latestKyc = $user->getLatestKycRequest();
        if ($latestKyc && $latestKyc->status === 'pending') {
            return redirect()
                ->route('kyc.show')
                ->with('error', 'شما قبلاً یک درخواست ارسال کرده‌اید که در حال بررسی است.');
        }

        // Get active KYC fields
        $fields = KycField::active()->ordered()->get();

        if ($fields->isEmpty()) {
            return redirect()
                ->route('kyc.show')
                ->with('error', 'هیچ فیلد احراز هویتی تعریف نشده است.');
        }

        // Build validation rules
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field->field_key] = $field->getValidationRule();
        }

        // Validate request
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()
                ->route('kyc.show')
                ->withErrors($validator)
                ->withInput();
        }

        // Create KYC request
        $kycRequest = KycRequest::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'submitted_data' => $this->extractTextData($fields, $request),
        ]);

        // Handle file uploads
        foreach ($fields as $field) {
            if (in_array($field->field_type, ['file', 'image']) && $request->hasFile($field->field_key)) {
                $file = $request->file($field->field_key);
                
                $filePath = $file->store('kyc-documents', 'local');
                
                KycFile::create([
                    'kyc_request_id' => $kycRequest->id,
                    'field_key' => $field->field_key,
                    'file_path' => $filePath,
                    'original_filename' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()
            ->route('kyc.show')
            ->with('success', 'درخواست احراز هویت شما با موفقیت ثبت شد و در حال بررسی است.');
    }

    /**
     * Check KYC status (AJAX endpoint)
     */
    public function checkStatus()
    {
        $user = auth()->user();
        $latestKyc = $user->getLatestKycRequest();

        return response()->json([
            'has_approved' => $user->hasApprovedKyc(),
            'latest_status' => $latestKyc ? $latestKyc->status : null,
            'latest_label' => $latestKyc ? $latestKyc->status_label : null,
        ]);
    }

    /**
     * Extract non-file data from request for JSON storage
     */
    protected function extractTextData($fields, $request): array
    {
        $data = [];
        
        foreach ($fields as $field) {
            if (!in_array($field->field_type, ['file', 'image'])) {
                $data[$field->field_key] = $request->input($field->field_key);
            }
        }

        return $data;
    }
}
