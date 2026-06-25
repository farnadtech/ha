<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Store;
use App\Models\SellerField;
use App\Models\SellerFieldSubmission;
use App\Services\SellerOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SellerRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * نمایش فرم درخواست فروشندگی
     */
    public function create()
    {
        $user = auth()->user();

        // بررسی احراز هویت
        if (!$user->isVerified()) {
            return redirect()->route('dashboard')
                ->with('error', 'برای درخواست فروشندگی باید ابتدا شماره تلفن یا ایمیل خود را تایید کنید.');
        }

        // اگر فروشنده فعال است
        if ($user->seller_status === 'active') {
            return redirect()->route('dashboard')
                ->with('info', 'شما هم‌اکنون فروشنده فعال هستید.');
        }

        // اگر درخواست در حال بررسی است
        if ($user->seller_status === 'pending') {
            return redirect()->route('seller-request.status')
                ->with('info', 'درخواست شما در حال بررسی است.');
        }

        // Load active seller fields
        $sellerFields = SellerField::active()->ordered()->get();

        // Load contract settings if enabled
        $contractEnabled = SiteSetting::get('seller_contract_enabled', false);
        $contractText = SiteSetting::get('seller_contract_text', '');

        // اگر تعلیق شده - اجازه دسترسی به فرم با پیام هشدار
        if ($user->seller_status === 'suspended') {
            $existingData = $user->seller_request_data ?? null;
            $showSuspensionWarning = true;
            return view('seller-request.create', compact(
                'existingData', 'showSuspensionWarning',
                'sellerFields', 'contractEnabled', 'contractText'
            ));
        }

        // اگر رد شده یا none، اجازه درخواست مجدد
        $existingData = null;
        if ($user->seller_status === 'rejected' && $user->seller_request_data) {
            $existingData = $user->seller_request_data;
        }

        return view('seller-request.create', compact(
            'existingData', 'sellerFields', 'contractEnabled', 'contractText'
        ));
    }

    /**
     * ثبت درخواست فروشندگی
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // بررسی احراز هویت
        if (!$user->isVerified()) {
            return redirect()->route('dashboard')
                ->with('error', 'برای درخواست فروشندگی باید ابتدا شماره تلفن یا ایمیل خود را تایید کنید.');
        }

        // بررسی اینکه فروشنده فعال نباشد
        if ($user->seller_status === 'active') {
            return redirect()->route('dashboard')
                ->with('error', 'شما هم‌اکنون فروشنده فعال هستید.');
        }

        // بررسی اینکه درخواست در حال بررسی نباشد
        if ($user->seller_status === 'pending') {
            return redirect()->route('seller-request.status')
                ->with('error', 'درخواست شما در حال بررسی است.');
        }

        // Validate base fields
        $rules = [
            'store_name' => 'required|string|max:255',
            'store_description' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'national_id' => [
                'required',
                'string',
                'max:10',
                'min:10',
                function ($attribute, $value, $fail) use ($user) {
                    $exists = \App\Models\User::whereNotNull('seller_request_data')
                        ->where('id', '!=', $user->id)
                        ->where('seller_request_data->national_id', $value)
                        ->exists();

                    if ($exists) {
                        $fail('این کد ملی قبلاً ثبت شده است.');
                    }
                },
            ],
            'bank_account' => 'required|string|max:50',
            'bank_name' => 'required|string|max:100',
        ];

        $messages = [
            'store_name.required' => 'نام فروشگاه الزامی است.',
            'store_description.required' => 'توضیحات فروشگاه الزامی است.',
            'phone.required' => 'شماره تلفن الزامی است.',
            'national_id.required' => 'کد ملی الزامی است.',
            'national_id.min' => 'کد ملی باید ۱۰ رقم باشد.',
            'national_id.max' => 'کد ملی باید ۱۰ رقم باشد.',
            'bank_account.required' => 'شماره حساب الزامی است.',
            'bank_name.required' => 'نام بانک الزامی است.',
        ];

        // Add dynamic field validation rules
        $sellerFields = SellerField::active()->ordered()->get();
        foreach ($sellerFields as $field) {
            $fieldRuleKey = "seller_field_{$field->field_key}";
            $rules[$fieldRuleKey] = $field->getValidationRule();
            if ($field->is_required) {
                $messages["{$fieldRuleKey}.required"] = "{$field->label} الزامی است.";
            }
        }

        $validated = $request->validate($rules, $messages);

        // Check if contract is enabled - if so, we need OTP verification
        $contractEnabled = SiteSetting::get('seller_contract_enabled', false);

        if ($contractEnabled) {
            // Handle file uploads first (before storing in session)
            $uploadedFiles = $this->handleFileUploads($request, $sellerFields, $user);
            
            // Remove file fields from validated data to avoid serialization issues
            $sessionData = $validated;
            foreach ($sellerFields as $field) {
                if (in_array($field->field_type, ['file', 'image'])) {
                    $fieldKey = "seller_field_{$field->field_key}";
                    unset($sessionData[$fieldKey]);
                }
            }
            
            // Get the phone number from the seller request form
            $requestPhone = $validated['phone'] ?? $user->phone;
            
            // Store validated data in session temporarily
            $request->session()->put('seller_request_data', $sessionData);
            $request->session()->put('seller_request_files', $uploadedFiles);

            // Generate and send OTP to the phone number from the form
            $otpService = app(SellerOtpService::class);
            $code = $otpService->generateOtp($user, $requestPhone);
            $otpService->sendOtp($user, $code, $requestPhone);

            return redirect()->route('seller-request.verify-otp');
        }

        // No contract required - save directly
        return $this->completeSellerRequest($user, $validated, $request, $sellerFields);
    }

    /**
     * Show OTP verification form for contract signing
     */
    public function verifyOtpForm()
    {
        $user = auth()->user();

        // If user is already active or has no pending request, redirect
        if ($user->seller_status === 'active' || $user->seller_status === 'pending') {
            return redirect()->route('dashboard');
        }

        // Check if session has pending data
        if (!session()->has('seller_request_data')) {
            return redirect()->route('seller-request.create');
        }

        $otpService = app(SellerOtpService::class);
        $expiry = $otpService->getActiveOtpExpiry($user);
        
        // Get the phone number from session data
        $sessionData = session()->get('seller_request_data', []);
        $requestPhone = $sessionData['phone'] ?? $user->phone;

        return view('seller-request.verify-otp', compact('expiry', 'requestPhone'));
    }

    /**
     * Verify OTP and complete seller request
     */
    public function verifyContract(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'otp_code' => 'required|string|size:6',
        ], [
            'otp_code.required' => 'کد تایید را وارد کنید.',
            'otp_code.size' => 'کد تایید باید ۶ رقم باشد.',
        ]);

        // Get the phone number from session to verify the correct OTP
        $validated = session()->get('seller_request_data', []);
        $requestPhone = $validated['phone'] ?? $user->phone;

        $otpService = app(SellerOtpService::class);

        if (!$otpService->verifyOtp($user, $request->otp_code, $requestPhone)) {
            return back()
                ->withInput()
                ->with('error', 'کد تایید نامعتبر است یا منقضی شده است.');
        }

        // Get pending data from session
        $uploadedFiles = session()->get('seller_request_files', []);

        // Clear session
        session()->forget(['seller_request_data', 'seller_request_files']);

        $sellerFields = SellerField::active()->ordered()->get();

        return $this->completeSellerRequest($user, $validated, null, $sellerFields, $uploadedFiles);
    }

    /**
     * Resend OTP code
     */
    public function resendOtp()
    {
        $user = auth()->user();

        if (!session()->has('seller_request_data')) {
            return redirect()->route('seller-request.create');
        }

        $sessionData = session()->get('seller_request_data', []);
        $requestPhone = $sessionData['phone'] ?? $user->phone;

        $otpService = app(SellerOtpService::class);
        $code = $otpService->generateOtp($user, $requestPhone);
        $otpService->sendOtp($user, $code, $requestPhone);

        return back()->with('success', 'کد تایید جدید ارسال شد.');
    }

    /**
     * Handle file uploads for dynamic seller fields
     */
    protected function handleFileUploads(Request $request, $sellerFields, $user): array
    {
        $uploadedFiles = [];

        foreach ($sellerFields as $field) {
            if (!in_array($field->field_type, ['file', 'image'])) {
                continue;
            }

            $fieldKey = "seller_field_{$field->field_key}";
            if ($request->hasFile($fieldKey)) {
                $file = $request->file($fieldKey);
                $path = $file->store("seller-documents/{$user->id}", 'local');
                $uploadedFiles[$field->field_key] = $path;
            }
        }

        return $uploadedFiles;
    }

    /**
     * Complete the seller request (save to DB)
     */
    protected function completeSellerRequest($user, array $validated, ?Request $request, $sellerFields, array $preUploadedFiles = [])
    {
        DB::beginTransaction();
        try {
            // Separate base fields from dynamic field values
            $baseFields = [
                'store_name', 'store_description', 'phone',
                'address', 'national_id', 'bank_account', 'bank_name',
            ];

            $baseData = array_intersect_key($validated, array_flip($baseFields));
            $dynamicData = array_diff_key($validated, array_flip($baseFields));

            // Save seller request
            $user->update([
                'seller_status' => 'pending',
                'seller_requested_at' => now(),
                'seller_request_data' => $baseData,
                'seller_rejection_reason' => null,
            ]);

            // Save dynamic field submissions
            // First, remove old submissions
            SellerFieldSubmission::where('user_id', $user->id)->delete();

            foreach ($sellerFields as $field) {
                $fieldKey = "seller_field_{$field->field_key}";
                $value = $dynamicData[$fieldKey] ?? null;
                $filePath = $preUploadedFiles[$field->field_key] ?? null;

                // Handle files from direct request (non-contract flow)
                if (in_array($field->field_type, ['file', 'image']) && $request && $request->hasFile($fieldKey)) {
                    $file = $request->file($fieldKey);
                    $filePath = $file->store("seller-documents/{$user->id}", 'local');
                }

                SellerFieldSubmission::create([
                    'user_id' => $user->id,
                    'field_id' => $field->id,
                    'field_value' => in_array($field->field_type, ['file', 'image']) ? ($filePath ?? '') : $value,
                    'file_path' => $filePath,
                ]);
            }

            // ارسال نوتیفیکیشن به ادمین
            $notificationService = app(\App\Services\NotificationService::class);
            $notificationService->notifySellerRequest($user);

            // بررسی تنظیمات: آیا نیاز به تایید دستی است؟
            $requireApproval = SiteSetting::get('require_seller_approval', true);

            if (!$requireApproval) {
                $this->approveSeller($user, $baseData);
            }

            DB::commit();

            if ($requireApproval) {
                return redirect()->route('dashboard')
                    ->with('success', 'درخواست شما با موفقیت ثبت شد و در انتظار تایید مدیریت است.');
            } else {
                return redirect()->route('dashboard')
                    ->with('success', 'تبریک! حساب فروشندگی شما فعال شد.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'خطا در ثبت درخواست: ' . $e->getMessage());
        }
    }

    /**
     * تایید خودکار فروشنده
     */
    protected function approveSeller($user, $data)
    {
        // تغییر نقش به seller
        $user->update([
            'role' => 'seller',
            'seller_status' => 'active',
            'seller_approved_at' => now(),
        ]);

        // ایجاد فروشگاه
        Store::create([
            'user_id' => $user->id,
            'store_name' => $data['store_name'],
            'slug' => \Str::slug($data['store_name']),
            'description' => $data['store_description'],
        ]);
    }

    /**
     * نمایش وضعیت درخواست
     */
    public function status()
    {
        $user = auth()->user();

        if (!$user->hasRequestedSeller()) {
            return redirect()->route('seller-request.create');
        }

        return view('seller-request.status', compact('user'));
    }
}
