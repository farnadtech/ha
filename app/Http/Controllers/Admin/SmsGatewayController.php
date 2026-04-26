<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MelipayamakSetting;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SmsGatewayController extends Controller
{
    public function index()
    {
        $settings = MelipayamakSetting::get();
        return view('admin.sms-gateways.index', compact('settings'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'body_id'  => 'required|string|max:50',
        ], [
            'username.required' => 'نام کاربری الزامی است.',
            'body_id.required'  => 'شناسه پترن (Body ID) برای ارسال کد OTP الزامی است.',
        ]);

        $existing = MelipayamakSetting::first();

        $data = [
            'username'    => $request->username,
            'from_number' => $request->from_number ?? '',
            'body_id'     => $request->body_id,
            'is_active'   => true,
        ];

        // رمز عبور — فقط اگه وارد شده آپدیت کن
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        } elseif (!$existing) {
            $data['password'] = '';
        }

        // api_key — فقط اگه وارد شده آپدیت کن
        if ($request->filled('api_key')) {
            $data['api_key'] = $request->api_key;
        } elseif (!$existing) {
            $data['api_key'] = '';
        }

        if ($existing) {
            $existing->fill($data)->save();
        } else {
            MelipayamakSetting::create($data);
        }

        app()->forgetInstance(SmsService::class);

        return back()->with('success', 'تنظیمات ملی پیامک با موفقیت ذخیره شد.');
    }

    public function test(Request $request)
    {
        $request->validate([
            'test_phone' => ['required', 'regex:/^09[0-9]{9}$/'],
        ], [
            'test_phone.required' => 'شماره موبایل الزامی است.',
            'test_phone.regex'    => 'شماره موبایل باید ۱۱ رقمی و با ۰۹ شروع شود.',
        ]);

        app()->forgetInstance(SmsService::class);
        $smsService = app(SmsService::class);

        // تست با SendOtp — نیازی به شماره فرستنده ندارد
        $testCode = '12345';
        $result   = $smsService->sendOtpWithLog($request->test_phone, $testCode);

        return back()
            ->with($result['success'] ? 'test_success' : 'test_error', $result['message'])
            ->with('test_response', $result['response']);
    }
}
