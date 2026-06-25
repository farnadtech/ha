<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KycFieldController extends Controller
{
    /**
     * Display a listing of KYC fields
     */
    public function index()
    {
        $fields = KycField::ordered()->get();
        
        return view('admin.kyc-fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new KYC field
     */
    public function create()
    {
        return view('admin.kyc-fields.create');
    }

    /**
     * Store a newly created KYC field
     */
    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'field_key' => 'required|string|max:255|unique:kyc_fields,field_key',
            'field_type' => 'required|in:text,number,textarea,file,image,date',
            'is_required' => 'boolean',
            'description' => 'nullable|string|max:500',
            'validation_rules' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        KycField::create([
            'label' => $request->label,
            'field_key' => $request->field_key,
            'field_type' => $request->field_type,
            'is_required' => $request->has('is_required'),
            'description' => $request->description,
            'validation_rules' => $request->validation_rules,
            'sort_order' => $request->sort_order,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.kyc-fields.index')
            ->with('success', 'فیلد احراز هویت با موفقیت ایجاد شد.');
    }

    /**
     * Show the form for editing the specified KYC field
     */
    public function edit(KycField $kycField)
    {
        return view('admin.kyc-fields.edit', compact('kycField'));
    }

    /**
     * Update the specified KYC field
     */
    public function update(Request $request, KycField $kycField)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'field_key' => 'required|string|max:255|unique:kyc_fields,field_key,' . $kycField->id,
            'field_type' => 'required|in:text,number,textarea,file,image,date',
            'is_required' => 'boolean',
            'description' => 'nullable|string|max:500',
            'validation_rules' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        $kycField->update([
            'label' => $request->label,
            'field_key' => $request->field_key,
            'field_type' => $request->field_type,
            'is_required' => $request->has('is_required'),
            'description' => $request->description,
            'validation_rules' => $request->validation_rules,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()
            ->route('admin.kyc-fields.index')
            ->with('success', 'فیلد احراز هویت با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified KYC field
     */
    public function destroy(KycField $kycField)
    {
        // Check if any submissions exist
        if ($kycField->is_active) {
            return redirect()
                ->route('admin.kyc-fields.index')
                ->with('error', 'ابتدا فیلد را غیرفعال کنید.');
        }

        $kycField->delete();

        return redirect()
            ->route('admin.kyc-fields.index')
            ->with('success', 'فیلد احراز هویت با موفقیت حذف شد.');
    }

    /**
     * Toggle active/inactive status
     */
    public function toggleActive(KycField $kycField)
    {
        $kycField->update(['is_active' => !$kycField->is_active]);

        return redirect()
            ->route('admin.kyc-fields.index')
            ->with('success', 'وضعیت فیلد با موفقیت تغییر کرد.');
    }

    /**
     * Update field sort order (AJAX)
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'field_ids' => 'required|array',
            'field_ids.*' => 'exists:kyc_fields,id',
        ]);

        foreach ($request->field_ids as $index => $fieldId) {
            KycField::where('id', $fieldId)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
