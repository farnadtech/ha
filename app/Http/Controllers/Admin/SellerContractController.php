<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SellerContractController extends Controller
{
    /**
     * Show contract settings
     */
    public function index()
    {
        $contractEnabled = SiteSetting::get('seller_contract_enabled', false);
        $contractText = SiteSetting::get('seller_contract_text', '');

        return view('admin.seller-contract.index', compact('contractEnabled', 'contractText'));
    }

    /**
     * Update contract settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'contract_text' => 'required|string',
        ]);

        SiteSetting::set(
            'seller_contract_enabled',
            $request->has('contract_enabled') ? '1' : '0',
            'boolean',
            'آیا قرارداد فروشندگی فعال است'
        );

        SiteSetting::set(
            'seller_contract_text',
            $request->contract_text,
            'text',
            'متن قرارداد فروشندگی'
        );

        return redirect()
            ->route('admin.seller-contract.index')
            ->with('success', 'تنظیمات قرارداد با موفقیت ذخیره شد.');
    }
}
