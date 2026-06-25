<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerField;
use App\Models\SellerFieldSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SellerFieldController extends Controller
{
    /**
     * Display a listing of seller fields
     */
    public function index()
    {
        $fields = SellerField::ordered()->get();

        return view('admin.seller-fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new seller field
     */
    public function create()
    {
        return view('admin.seller-fields.create');
    }

    /**
     * Store a newly created seller field
     */
    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'field_key' => 'required|string|max:255|unique:seller_fields,field_key',
            'field_type' => 'required|in:text,number,textarea,file,image,date',
            'is_required' => 'boolean',
            'description' => 'nullable|string|max:500',
            'validation_rules' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        SellerField::create([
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
            ->route('admin.seller-fields.index')
            ->with('success', 'فیلد فروشندگی با موفقیت ایجاد شد.');
    }

    /**
     * Show the form for editing the specified seller field
     */
    public function edit(SellerField $sellerField)
    {
        return view('admin.seller-fields.edit', compact('sellerField'));
    }

    /**
     * Update the specified seller field
     */
    public function update(Request $request, SellerField $sellerField)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'field_key' => 'required|string|max:255|unique:seller_fields,field_key,' . $sellerField->id,
            'field_type' => 'required|in:text,number,textarea,file,image,date',
            'is_required' => 'boolean',
            'description' => 'nullable|string|max:500',
            'validation_rules' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        $sellerField->update([
            'label' => $request->label,
            'field_key' => $request->field_key,
            'field_type' => $request->field_type,
            'is_required' => $request->has('is_required'),
            'description' => $request->description,
            'validation_rules' => $request->validation_rules,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()
            ->route('admin.seller-fields.index')
            ->with('success', 'فیلد فروشندگی با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified seller field
     */
    public function destroy(SellerField $sellerField)
    {
        if ($sellerField->is_active) {
            return redirect()
                ->route('admin.seller-fields.index')
                ->with('error', 'ابتدا فیلد را غیرفعال کنید.');
        }

        $sellerField->delete();

        return redirect()
            ->route('admin.seller-fields.index')
            ->with('success', 'فیلد فروشندگی با موفقیت حذف شد.');
    }

    /**
     * Toggle active/inactive status
     */
    public function toggleActive(SellerField $sellerField)
    {
        $sellerField->update(['is_active' => !$sellerField->is_active]);

        return redirect()
            ->route('admin.seller-fields.index')
            ->with('success', 'وضعیت فیلد با موفقیت تغییر کرد.');
    }

    /**
     * Update field sort order (AJAX)
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'field_ids' => 'required|array',
            'field_ids.*' => 'exists:seller_fields,id',
        ]);

        foreach ($request->field_ids as $index => $fieldId) {
            SellerField::where('id', $fieldId)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * View submissions for a specific user (admin)
     */
    public function viewSubmissions(int $userId)
    {
        $submissions = SellerFieldSubmission::where('user_id', $userId)
            ->with('field')
            ->get();

        $user = \App\Models\User::findOrFail($userId);

        return view('admin.seller-fields.submissions', compact('submissions', 'user'));
    }

    /**
     * Download a seller field file submission
     */
    public function downloadFile(SellerFieldSubmission $submission)
    {
        if (!$submission->file_path || !Storage::disk('local')->exists($submission->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($submission->file_path, $submission->original_filename);
    }
}
