# Seller Dynamic Fields & Contract Agreement System

## Overview
This plan implements two major features for the seller registration system:
1. **Dynamic Seller Fields**: Admin-configurable custom fields for seller registration (similar to KYC fields)
2. **Contract Agreement with SMS Verification**: Optional contract popup with SMS OTP verification before submitting seller request

---

## Task 1: Database Migrations

### 1.1 Create `seller_fields` table migration
- File: `database/migrations/2026_06_24_100000_create_seller_fields_table.php`
- Columns: id, label, field_key, field_type (text/number/textarea/file/image/date), is_required, description, validation_rules, sort_order, is_active, timestamps
- Similar structure to `kyc_fields` table

### 1.2 Create `seller_field_submissions` table migration
- File: `database/migrations/2026_06_24_100001_create_seller_field_submissions_table.php`
- Columns: id, user_id, field_id, field_value (text), file_path (nullable), timestamps
- Stores user submissions for dynamic fields

### 1.3 Add contract settings to `site_settings` table
- Add settings via seeder or migration:
  - `seller_contract_enabled` (boolean)
  - `seller_contract_text` (text - contract content)
  - `seller_contract_sms_pattern_id` (string - SMS pattern ID for OTP)

---

## Task 2: Models

### 2.1 Create `SellerField` model
- File: `app/Models/SellerField.php`
- Similar to `KycField` model
- Scopes: `active()`, `ordered()`
- Method: `getValidationRule()`

### 2.2 Create `SellerFieldSubmission` model
- File: `app/Models/SellerFieldSubmission.php`
- Relationships: `user()`, `field()`
- Attributes: `field_value`, `file_path`

---

## Task 3: Admin Controllers

### 3.1 Create `Admin\SellerFieldController`
- File: `app/Http/Controllers/Admin/SellerFieldController.php`
- Methods:
  - `index()` - List all seller fields
  - `create()` - Show create form
  - `store()` - Save new field
  - `edit($id)` - Show edit form
  - `update($id)` - Update field
  - `destroy($id)` - Delete field
  - `toggleActive($id)` - Toggle active status
  - `updateOrder()` - Reorder fields

### 3.2 Create `Admin\SellerContractController`
- File: `app/Http/Controllers/Admin/SellerContractController.php`
- Methods:
  - `index()` - Show contract settings
  - `update()` - Save contract settings (enable/disable, text, SMS pattern)

---

## Task 4: Admin Views

### 4.1 Seller Fields Management
- `resources/views/admin/seller-fields/index.blade.php` - List fields with toggle/reorder
- `resources/views/admin/seller-fields/create.blade.php` - Create form
- `resources/views/admin/seller-fields/edit.blade.php` - Edit form
- Similar to KYC field views

### 4.2 Seller Contract Settings
- `resources/views/admin/seller-contract/index.blade.php`
- Toggle: Enable/Disable contract requirement
- Textarea: Contract text (rich text or plain)
- Input: SMS pattern ID for OTP
- Preview: Show how contract will appear to users

### 4.3 Update Admin Navigation
- Add "فیلدهای فروشندگی" link under "کاربران" section
- Add "قرارداد فروشندگی" link under "تنظیمات" section

---

## Task 5: User-Facing Seller Request Flow

### 5.1 Update `SellerRequestController`
- File: `app/Http/Controllers/SellerRequestController.php`
- Modify `create()` method:
  - Load active seller fields
  - Load contract settings if enabled
  - Pass to view
- Modify `store()` method:
  - Validate dynamic fields
  - Handle file uploads
  - Store field submissions
  - If contract enabled:
    - Generate OTP code
    - Send SMS to user's phone
    - Store pending request with OTP
    - Return view for OTP verification
- Add `verifyContract()` method:
  - Receive OTP code
  - Verify against stored code
  - Complete seller request if valid
  - Send notifications

### 5.2 Update Seller Request View
- File: `resources/views/seller-request/create.blade.php`
- Add dynamic fields section (similar to KYC form)
- Add contract popup modal (if enabled):
  - Display contract text
  - "امضا و تایید" button
  - OTP input field
  - "ارسال کد" button
  - Countdown timer for OTP expiration

### 5.3 Add OTP Verification View
- File: `resources/views/seller-request/verify-otp.blade.php`
- Input field for OTP code
- Resend OTP button (with cooldown)
- Timer showing expiration
- Form to submit verification

---

## Task 6: Routes

### 6.1 Add Admin Routes
- File: `routes/web.php`
- Add routes for seller fields CRUD
- Add routes for seller contract settings

### 6.2 Add User Routes
- Add route for OTP verification endpoint
- Add route for resending OTP

---

## Task 7: SMS Integration

### 7.1 Create OTP Generation Service
- File: `app/Services/SellerOtpService.php`
- Methods:
  - `generateOtp($user)` - Generate 6-digit code
  - `sendOtp($user, $code)` - Send via SMS using pattern
  - `verifyOtp($user, $code)` - Verify code
  - `isOtpExpired($user)` - Check expiration (10 minutes)

### 7.2 Add SMS Pattern Setting
- Use existing `NotificationSetting` system
- Add new event: `seller_contract_verification`
- Pattern variables: `{code}`, `{expiration_minutes}`

---

## Task 8: Database Seeders

### 8.1 Seed Seller Contract Settings
- Add default values to `site_settings`:
  - `seller_contract_enabled` = false
  - `seller_contract_text` = default contract text
  - `seller_contract_sms_pattern_id` = empty

### 8.2 Seed Notification Setting
- Add `seller_contract_verification` event to `notification_settings` table

---

## Task 9: Testing & Validation

### 9.1 Test Admin Features
- Create/edit/delete seller fields
- Enable/disable contract
- Set SMS pattern
- View submissions in admin panel

### 9.2 Test User Flow
- Fill seller request with dynamic fields
- Sign contract (if enabled)
- Receive and enter OTP
- Complete registration

---

## Implementation Order

1. **Database**: Create migrations and run them
2. **Models**: Create SellerField and SellerFieldSubmission models
3. **Admin Controllers**: Build seller field management
4. **Admin Views**: Create field management UI
5. **User Controller**: Update SellerRequestController
6. **User Views**: Update seller request form with dynamic fields
7. **Contract System**: Build contract popup and OTP verification
8. **Routes**: Add all necessary routes
9. **SMS Integration**: Implement OTP service
10. **Testing**: Test complete flow

---

## Key Features

### Dynamic Fields
- Admin can add unlimited custom fields
- Support for text, number, textarea, file, image, date types
- Fields can be marked as required/optional
- Sortable display order
- Active/inactive toggle

### Contract Agreement
- Optional feature (admin can enable/disable)
- Rich contract text display
- Modal popup before submission
- SMS OTP verification
- 10-minute OTP expiration
- Resend OTP functionality

### File Storage
- Dynamic field files stored in `storage/app/seller-documents/`
- Secure access via controller
- Admin can view/download submissions

---

## Files to Create/Modify

### New Files
- 2 migrations
- 2 models
- 2 admin controllers
- 5 admin views
- 1 user controller (modify existing)
- 2 user views (modify 1, create 1)
- 1 service class
- 1 seeder

### Modified Files
- `routes/web.php` - Add new routes
- `app/Http/Controllers/SellerRequestController.php` - Add dynamic field handling
- `resources/views/seller-request/create.blade.php` - Add dynamic fields and contract
- `resources/views/layouts/admin.blade.php` - Add navigation links
