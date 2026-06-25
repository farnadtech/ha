<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialLog;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanySettingsController extends Controller
{
    /**
     * Show company legal info settings
     */
    public function companyInfo()
    {
        $settings = [
            'company_legal_name' => SiteSetting::get('company_legal_name', 'حراجینو'),
            'company_national_id' => SiteSetting::get('company_national_id', ''),
            'company_registration_number' => SiteSetting::get('company_registration_number', ''),
            'company_economic_code' => SiteSetting::get('company_economic_code', ''),
            'company_postal_code' => SiteSetting::get('company_postal_code', ''),
            'company_address' => SiteSetting::get('company_address', ''),
            'company_phone' => SiteSetting::get('company_phone', ''),
            'company_email' => SiteSetting::get('company_email', ''),
            'company_website' => SiteSetting::get('company_website', url('/')),
            'company_ceo_name' => SiteSetting::get('company_ceo_name', ''),
        ];

        return view('admin.financial-documents.company-info', compact('settings'));
    }

    /**
     * Update company legal info
     */
    public function updateCompanyInfo(Request $request)
    {
        $request->validate([
            'company_legal_name' => 'required|string|max:200',
            'company_national_id' => 'nullable|string|max:20',
            'company_registration_number' => 'nullable|string|max:20',
            'company_economic_code' => 'nullable|string|max:20',
            'company_postal_code' => 'nullable|string|max:15',
            'company_address' => 'nullable|string|max:500',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email|max:100',
            'company_website' => 'nullable|url|max:200',
            'company_ceo_name' => 'nullable|string|max:100',
        ]);

        $fields = [
            'company_legal_name', 'company_national_id', 'company_registration_number',
            'company_economic_code', 'company_postal_code', 'company_address',
            'company_phone', 'company_email', 'company_website', 'company_ceo_name',
        ];

        foreach ($fields as $field) {
            SiteSetting::set($field, $request->input($field, ''));
        }

        SiteSetting::clearCache();

        FinancialLog::log('company_info_updated', auth()->id(), null, [
            'fields' => $fields,
        ]);

        return redirect()->route('admin.company-settings.index')
            ->with('success', 'اطلاعات حقوقی شرکت با موفقیت ذخیره شد.');
    }

    /**
     * Show digital stamp settings
     */
    public function stampSettings()
    {
        $settings = [
            'stamp_path' => SiteSetting::get('digital_stamp_path', ''),
            'stamp_enabled' => SiteSetting::get('digital_stamp_enabled', false),
            'stamp_position' => SiteSetting::get('digital_stamp_position', 'bottom-right'),
            'stamp_size' => SiteSetting::get('digital_stamp_size', 'medium'),
            'stamp_opacity' => SiteSetting::get('digital_stamp_opacity', 70),
            'stamp_show_logo' => SiteSetting::get('digital_stamp_show_logo', true),
            'stamp_on_buyer_receipt' => SiteSetting::get('digital_stamp_on_buyer_receipt', false),
            'stamp_on_seller_settlement_report' => SiteSetting::get('digital_stamp_on_seller_settlement_report', true),
            'stamp_on_platform_commission_invoice' => SiteSetting::get('digital_stamp_on_platform_commission_invoice', true),
            'stamp_on_penalty_receipt' => SiteSetting::get('digital_stamp_on_penalty_receipt', true),
            'stamp_last_changed_at' => SiteSetting::get('digital_stamp_last_changed_at', ''),
            'stamp_last_changed_by' => SiteSetting::get('digital_stamp_last_changed_by', ''),
        ];

        return view('admin.financial-documents.stamp-settings', compact('settings'));
    }

    /**
     * Upload digital stamp image
     */
    public function uploadStamp(Request $request)
    {
        $request->validate([
            'stamp_image' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Delete old stamp
        $oldPath = SiteSetting::get('digital_stamp_path', '');
        if ($oldPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        // Store in non-public location for security
        $path = $request->file('stamp_image')->store('digital-stamps', 'local');
        SiteSetting::set('digital_stamp_path', $path);
        SiteSetting::set('digital_stamp_last_changed_at', now()->format('Y-m-d H:i:s'));
        SiteSetting::set('digital_stamp_last_changed_by', auth()->user()->name);
        SiteSetting::clearCache();

        FinancialLog::log('digital_stamp_uploaded', auth()->id(), null, [
            'path' => $path,
            'old_path' => $oldPath,
        ]);

        return redirect()->route('admin.financial-documents.stamp-settings')
            ->with('success', 'مهر دیجیتال با موفقیت آپلود شد.');
    }

    /**
     * Delete digital stamp
     */
    public function deleteStamp()
    {
        $oldPath = SiteSetting::get('digital_stamp_path', '');
        if ($oldPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        SiteSetting::set('digital_stamp_path', '');
        SiteSetting::set('digital_stamp_last_changed_at', now()->format('Y-m-d H:i:s'));
        SiteSetting::set('digital_stamp_last_changed_by', auth()->user()->name);
        SiteSetting::clearCache();

        FinancialLog::log('digital_stamp_deleted', auth()->id(), null, [
            'old_path' => $oldPath,
        ]);

        return redirect()->route('admin.financial-documents.stamp-settings')
            ->with('success', 'مهر دیجیتال با موفقیت حذف شد.');
    }

    /**
     * Update stamp display settings
     */
    public function updateStampSettings(Request $request)
    {
        $request->validate([
            'digital_stamp_position' => 'required|in:bottom-right,bottom-left,bottom-center',
            'digital_stamp_size' => 'required|in:small,medium,large,custom',
            'digital_stamp_custom_size' => 'nullable|integer|min:50|max:500',
            'digital_stamp_opacity' => 'required|integer|min:30|max:100',
        ]);

        SiteSetting::set('digital_stamp_enabled', $request->has('digital_stamp_enabled'), 'boolean');
        SiteSetting::set('digital_stamp_position', $request->digital_stamp_position);
        SiteSetting::set('digital_stamp_size', $request->digital_stamp_size);
        SiteSetting::set('digital_stamp_custom_size', $request->input('digital_stamp_custom_size', 150), 'integer');
        SiteSetting::set('digital_stamp_opacity', $request->digital_stamp_opacity, 'integer');
        SiteSetting::set('digital_stamp_show_logo', $request->has('digital_stamp_show_logo'), 'boolean');

        // Per-document type toggles
        $docTypes = ['buyer_receipt', 'seller_settlement_report', 'platform_commission_invoice', 'penalty_receipt'];
        foreach ($docTypes as $type) {
            SiteSetting::set('digital_stamp_on_' . $type, $request->has('digital_stamp_on_' . $type), 'boolean');
        }

        SiteSetting::clearCache();

        FinancialLog::log('stamp_settings_updated', auth()->id(), null, [
            'position' => $request->digital_stamp_position,
            'size' => $request->digital_stamp_size,
            'opacity' => $request->digital_stamp_opacity,
        ]);

        return redirect()->route('admin.financial-documents.stamp-settings')
            ->with('success', 'تنظیمات مهر دیجیتال با موفقیت ذخیره شد.');
    }

    /**
     * Serve stamp image (secure, admin-only)
     */
    public function serveStampImage()
    {
        $path = SiteSetting::get('digital_stamp_path', '');

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->response($path);
    }
}
