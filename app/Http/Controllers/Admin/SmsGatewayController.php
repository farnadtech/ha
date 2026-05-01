<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsProvider;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SmsGatewayController extends Controller
{
    public function index()
    {
        $providers = SmsProvider::orderBy('name')->get();
        $activeProvider = SmsProvider::getActive();

        return view('admin.sms-gateways.index', compact('providers', 'activeProvider'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|in:melipayamak,smsir',
            'config' => 'required|array',
        ]);

        $displayNames = [
            'melipayamak' => 'ملی پیامک',
            'smsir'       => 'SMS.ir',
        ];

        // اعتبارسنجی بر اساس نوع درگاه
        if ($request->name === 'melipayamak') {
            $request->validate([
                'config.username' => 'required|string|max:100',
            ], [
                'config.username.required' => 'نام کاربری الزامی است.',
            ]);
        } elseif ($request->name === 'smsir') {
            $request->validate([
                'config.api_key' => 'required|string|max:200',
            ], [
                'config.api_key.required' => 'کلید API الزامی است.',
            ]);
        }

        // اگر provider قبلاً وجود داشته، config قدیمی رو با جدید merge کن
        // تا فیلدهای خالی (مثل password) مقادیر قبلی رو پاک نکنن
        $existing = SmsProvider::where('name', $request->name)->first();
        $newConfig = $request->input('config', []);

        if ($existing) {
            $oldConfig = $existing->config ?? [];
            // فقط فیلدهایی که مقدار دارن رو آپدیت کن، بقیه از قدیمی بمونن
            foreach ($newConfig as $key => $value) {
                if ($value !== null && $value !== '') {
                    $oldConfig[$key] = $value;
                }
            }
            $mergedConfig = $oldConfig;
        } else {
            $mergedConfig = $newConfig;
        }

        $provider = SmsProvider::updateOrCreate(
            ['name' => $request->name],
            [
                'display_name' => $displayNames[$request->name],
                'config'       => $mergedConfig,
            ]
        );

        app()->forgetInstance(SmsService::class);

        return back()->with('success', "تنظیمات {$provider->display_name} با موفقیت ذخیره شد.");
    }

    public function activate(Request $request, SmsProvider $smsProvider)
    {
        SmsProvider::query()->update(['is_active' => false]);
        $smsProvider->update(['is_active' => true]);
        $smsProvider->setAsDefault();

        app()->forgetInstance(SmsService::class);

        return back()->with('success', "درگاه {$smsProvider->display_name} فعال شد.");
    }

    public function deactivate(Request $request, SmsProvider $smsProvider)
    {
        $smsProvider->update(['is_active' => false]);

        app()->forgetInstance(SmsService::class);

        return back()->with('success', "درگاه {$smsProvider->display_name} غیرفعال شد.");
    }

    public function test(Request $request, SmsProvider $smsProvider)
    {
        $request->validate([
            'test_phone' => ['required', 'regex:/^09[0-9]{9}$/'],
        ], [
            'test_phone.required' => 'شماره موبایل الزامی است.',
            'test_phone.regex'    => 'شماره موبایل باید ۱۱ رقمی و با ۰۹ شروع شود.',
        ]);

        // ID درگاه فعال قبلی رو ذخیره کن (نه object رو - چون بعد از bulk update stale میشه)
        $originalActiveId = SmsProvider::where('is_active', true)->value('id');

        // موقتاً این درگاه را فعال کن برای تست
        SmsProvider::query()->update(['is_active' => false]);
        $smsProvider->update(['is_active' => true]);

        app()->forgetInstance(SmsService::class);
        $smsService = app(SmsService::class);

        $result = $smsService->testConnection($request->test_phone);

        // بازگرداندن وضعیت قبلی
        SmsProvider::query()->update(['is_active' => false]);
        if ($originalActiveId) {
            SmsProvider::where('id', $originalActiveId)->update(['is_active' => true]);
        }

        app()->forgetInstance(SmsService::class);

        return back()
            ->with($result['success'] ? 'test_success' : 'test_error', $result['message'])
            ->with('test_response', $result['response'] ?? '');
    }

    public function destroy(SmsProvider $smsProvider)
    {
        $name = $smsProvider->display_name;
        $smsProvider->delete();

        app()->forgetInstance(SmsService::class);

        return back()->with('success', "درگاه {$name} حذف شد.");
    }
}
