# Buyer KYC Stage 2 Verification System

## Overview
Add a second-stage verification (احراز مرحله دو) for buyers that must be completed before they can withdraw funds from their wallet. Admin can configure required fields dynamically, users submit documents, and admin reviews/approves/rejects requests.

## Architecture

### Database Layer

#### 1. Migration: `create_kyc_fields_table`
Create table to store admin-configurable KYC field definitions:
- `id` (primary)
- `label` (string) - Persian label like "تصویر کارت ملی"
- `field_key` (string, unique) - English key like "national_card_image"
- `field_type` (enum: 'text', 'number', 'textarea', 'file', 'image', 'date')
- `is_required` (boolean)
- `description` (text, nullable) - Helper text shown to user
- `validation_rules` (string, nullable) - Laravel validation rules
- `sort_order` (integer) - Display order
- `is_active` (boolean)
- `created_at`, `updated_at`

#### 2. Migration: `create_kyc_requests_table`
Create table to store user KYC submissions:
- `id` (primary)
- `user_id` (foreign key to users)
- `status` (enum: 'pending', 'approved', 'rejected')
- `submitted_data` (JSON) - User's submitted field values
- `reject_reason` (text, nullable)
- `reviewed_by` (foreign key to users - admin)
- `reviewed_at` (timestamp, nullable)
- `created_at`, `updated_at`

#### 3. Migration: `create_kyc_files_table`
Store uploaded files separately for security:
- `id` (primary)
- `kyc_request_id` (foreign key)
- `field_key` (string) - Which field this file belongs to
- `file_path` (string) - Stored in `storage/app/kyc-documents/`
- `original_filename` (string)
- `created_at`

### Models

#### 4. Create `KycField` model
- Fillable: all fields except id/timestamps
- Scope: `active()`, `ordered()`
- Methods: `getValidationRule()` - returns Laravel validation rule string

#### 5. Create `KycRequest` model
- Fillable: user_id, status, submitted_data, reject_reason, reviewed_by, reviewed_at
- Relationships: `user()`, `reviewer()`, `files()`
- Methods:
  - `getStatusLabelAttribute()` - Persian status labels
  - `getStatusColorAttribute()` - Tailwind color classes
  - `isApproved()` - check if status is 'approved'
  - `getFileForField($fieldKey)` - get uploaded file for a field

#### 6. Update `User` model
- Add relationship: `kycRequests()` - hasMany KycRequest
- Add method: `hasApprovedKyc()` - checks if user has an approved KYC request
- Add method: `getLatestKycRequest()` - gets most recent KYC request

### Admin Panel

#### 7. Create `KycFieldController` (Admin)
File: `app/Http/Controllers/Admin/KycFieldController.php`
- `index()` - List all KYC fields with active/inactive status
- `create()` - Show form to add new field
- `store()` - Save new KYC field
- `edit($id)` - Edit existing field
- `update($id)` - Update field
- `destroy($id)` - Delete field (if no submissions exist)
- `toggleActive($id)` - Toggle field active/inactive
- `updateOrder()` - AJAX endpoint to update field sort order

Views in `resources/views/admin/kyc-fields/`:
- `index.blade.php` - Table of fields with drag-drop reordering
- `create.blade.php` - Form with: label, field_key (auto-generated), type, required checkbox, description, validation rules
- `edit.blade.php` - Same form pre-filled

#### 8. Create `KycRequestController` (Admin)
File: `app/Http/Controllers/Admin/KycRequestController.php`
- `index()` - List all KYC requests with filters (status, date, user search)
- `show($id)` - View single request with:
  - User info
  - All submitted field values
  - Downloadable uploaded files (from private storage)
  - Approve/Reject buttons
- `approve($id)` - Approve request (sets status='approved', reviewed_by, reviewed_at)
- `reject(Request $request, $id)` - Reject with reason

Views in `resources/views/admin/kyc-requests/`:
- `index.blade.php` - Table with: user name, status badge, submission date, actions (view/approve/reject)
- `show.blade.php` - Detailed view with:
  - User card (name, email, phone, role)
  - Submitted data rendered as form-like display
  - File download links (streamed from private storage)
  - Action buttons with modal for reject reason

#### 9. Update Admin Navigation
File: `resources/views/layouts/admin.blade.php`
Add menu item under existing section or create new "احراز هویت" section:
- "فیلدهای احراز هویت" → route: `admin.kyc-fields.index`
- "درخواست‌های احراز هویت" → route: `admin.kyc-requests.index`

### User Side

#### 10. Create `KycController` (User)
File: `app/Http/Controllers/KycController.php`
- `show()` - Show KYC submission form with:
  - If user already has approved KYC: show success message with status badge
  - If user has pending KYC: show pending message with submitted data
  - If user has rejected KYC: show rejection reason + option to resubmit
  - Otherwise: show form with admin-configured fields
- `store(Request $request)` - Submit KYC request:
  - Validate against active KYC fields
  - Handle file uploads to private storage
  - Create KycRequest with submitted_data JSON
  - Clear cache
- `checkStatus()` - AJAX endpoint to check KYC status (used by wallet page)

View: `resources/views/kyc/show.blade.php`
- Form with dynamic fields based on active KYC fields
- File inputs with preview for image types
- Validation error display
- Status indicators for existing requests

#### 11. Update WalletController
File: `app/Http/Controllers/WalletController.php`
Modify `withdraw()` method:
```php
public function withdraw(Request $request)
{
    $user = auth()->user();
    
    // Check if user is buyer and requires KYC Stage 2
    if ($user->role === 'buyer' && !$user->hasApprovedKyc()) {
        return redirect()
            ->route('kyc.show')
            ->with('error', 'برای ثبت درخواست برداشت، ابتدا باید فرایند احراز هویت مرحله دوم را تکمیل کنید.');
    }
    
    // ... rest of withdraw logic
}
```

#### 12. Update Wallet View
File: `resources/views/wallet/show.blade.php` (or wherever withdrawal form is)
Add KYC status banner above withdrawal form:
- If buyer AND no approved KYC: Show warning banner with link to KYC page
- If buyer AND pending KYC: Show info banner "درخواست شما در حال بررسی است"
- If buyer AND rejected KYC: Show error banner with link to resubmit

### File Security

#### 13. Create file streaming controller
File: `app/Http/Controllers/Admin/KycFileController.php`
- `download($fileId)` - Stream file from private storage:
  - Check admin authentication
  - Use `Storage::download()` to serve file with correct headers
  - Never expose direct file URL

Route: `GET /admin/kyc-files/{file}/download` (protected by admin middleware)

### Routes

#### 14. Update `routes/web.php`
Add routes:

Admin routes (inside admin middleware group):
```php
Route::prefix('kyc-fields')->name('kyc-fields.')->group(function () {
    Route::get('/', [KycFieldController::class, 'index'])->name('index');
    Route::get('/create', [KycFieldController::class, 'create'])->name('create');
    Route::post('/', [KycFieldController::class, 'store'])->name('store');
    Route::get('/{kycField}/edit', [KycFieldController::class, 'edit'])->name('edit');
    Route::put('/{kycField}', [KycFieldController::class, 'update'])->name('update');
    Route::delete('/{kycField}', [KycFieldController::class, 'destroy'])->name('destroy');
    Route::patch('/{kycField}/toggle', [KycFieldController::class, 'toggleActive'])->name('toggle');
    Route::post('/reorder', [KycFieldController::class, 'updateOrder'])->name('reorder');
});

Route::prefix('kyc-requests')->name('kyc-requests.')->group(function () {
    Route::get('/', [KycRequestController::class, 'index'])->name('index');
    Route::get('/{kycRequest}', [KycRequestController::class, 'show'])->name('show');
    Route::post('/{kycRequest}/approve', [KycRequestController::class, 'approve'])->name('approve');
    Route::post('/{kycRequest}/reject', [KycRequestController::class, 'reject'])->name('reject');
});

Route::prefix('kyc-files')->name('kyc-files.')->group(function () {
    Route::get('/{file}/download', [KycFileController::class, 'download'])->name('download');
});
```

User routes (inside auth middleware group):
```php
Route::get('/kyc', [KycController::class, 'show'])->name('kyc.show');
Route::post('/kyc', [KycController::class, 'store'])->name('kyc.store');
Route::get('/kyc/status', [KycController::class, 'checkStatus'])->name('kyc.status');
```

### Implementation Order

1. **Migrations** (3 files) - Database tables
2. **Models** (3 files) - KycField, KycRequest, KycFile + update User
3. **Admin Controllers** (2 files) - KycFieldController, KycRequestController
4. **Admin Views** (4 files) - kyc-fields index/create/edit, kyc-requests index/show
5. **User Controller** (1 file) - KycController
6. **User View** (1 file) - kyc/show.blade.php
7. **File Security** (1 file) - KycFileController
8. **Update Existing Files** (3 files) - WalletController, wallet view, admin layout, routes
9. **Testing** - Verify withdrawal restriction, file uploads, admin review flow

### Key Technical Decisions

- **Private file storage**: Files stored in `storage/app/kyc-documents/` (not public)
- **Dynamic validation**: Each KYC field can have custom Laravel validation rules
- **JSON storage**: User submissions stored as JSON for flexibility
- **Admin-configurable**: No code changes needed to add/remove KYC fields
- **Role-based**: Only buyers are restricted by KYC Stage 2 (sellers have separate verification)
