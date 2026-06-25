<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycFile;
use Illuminate\Support\Facades\Storage;

class KycFileController extends Controller
{
    /**
     * Download KYC file from private storage
     */
    public function download(KycFile $file)
    {
        // Verify admin authorization
        if (!auth()->user()->isStaffOrAdmin()) {
            abort(403, 'شما دسترسی به این بخش را ندارید.');
        }

        $filePath = $file->file_path;

        if (!Storage::disk('local')->exists($filePath)) {
            abort(404, 'فایل مورد نظر یافت نشد.');
        }

        return Storage::disk('local')->download($filePath, $file->original_filename);
    }
}
