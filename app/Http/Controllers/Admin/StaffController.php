<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function __construct()
    {
        // Only full admins can manage staff (not staff themselves)
        $this->middleware(function ($request, $next) {
            if (!$request->user() || !$request->user()->isAdmin()) {
                abort(403, 'فقط مدیران اصلی می‌توانند کارمندان را مدیریت کنند.');
            }
            return $next($request);
        });
    }

    /**
     * List all staff members
     */
    public function index()
    {
        $staff = User::staff()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalPermissions = collect(User::AVAILABLE_PERMISSIONS)
            ->values()
            ->flatMap(fn($group) => array_keys($group))
            ->count();

        return view('admin.staff.index', compact('staff', 'totalPermissions'));
    }

    /**
     * Show create staff form
     */
    public function create()
    {
        $permissionGroups = User::AVAILABLE_PERMISSIONS;

        return view('admin.staff.create', compact('permissionGroups'));
    }

    /**
     * Store new staff member
     */
    public function store(Request $request)
    {
        $allPermissionKeys = collect(User::AVAILABLE_PERMISSIONS)
            ->values()
            ->flatMap(fn($group) => array_keys($group))
            ->toArray();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'nullable|string|max:20',
            'password'    => ['required', 'string', Password::min(8), 'confirmed'],
            'permissions' => 'nullable|array',
            'permissions.*' => [Rule::in($allPermissionKeys)],
        ], [
            'name.required'     => 'نام الزامی است.',
            'email.required'    => 'ایمیل الزامی است.',
            'email.email'       => 'ایمیل معتبر نیست.',
            'email.unique'      => 'این ایمیل قبلا ثبت شده است.',
            'password.required' => 'رمز عبور الزامی است.',
            'password.min'      => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'password'    => Hash::make($validated['password']),
            'role'        => 'staff',
            'permissions' => $validated['permissions'] ?? [],
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'کارمند "' . $user->name . '" با موفقیت ایجاد شد.');
    }

    /**
     * Show edit staff form
     */
    public function edit(User $staff)
    {
        // Ensure we're editing a staff member
        if (!$staff->isStaff()) {
            abort(404);
        }

        $permissionGroups = User::AVAILABLE_PERMISSIONS;

        return view('admin.staff.edit', compact('staff', 'permissionGroups'));
    }

    /**
     * Update staff member
     */
    public function update(Request $request, User $staff)
    {
        if (!$staff->isStaff()) {
            abort(404);
        }

        $allPermissionKeys = collect(User::AVAILABLE_PERMISSIONS)
            ->values()
            ->flatMap(fn($group) => array_keys($group))
            ->toArray();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $staff->id,
            'phone'       => 'nullable|string|max:20',
            'password'    => ['nullable', 'string', Password::min(8), 'confirmed'],
            'permissions' => 'nullable|array',
            'permissions.*' => [Rule::in($allPermissionKeys)],
        ], [
            'name.required'     => 'نام الزامی است.',
            'email.required'    => 'ایمیل الزامی است.',
            'email.email'       => 'ایمیل معتبر نیست.',
            'email.unique'      => 'این ایمیل قبلا ثبت شده است.',
            'password.min'      => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        $updateData = [
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'permissions' => $validated['permissions'] ?? [],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $staff->update($updateData);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'اطلاعات کارمند "' . $staff->name . '" با موفقیت به‌روزرسانی شد.');
    }

    /**
     * Delete staff member
     */
    public function destroy(User $staff)
    {
        if (!$staff->isStaff()) {
            return response()->json(['success' => false, 'message' => 'این کاربر کارمند نیست.'], 404);
        }

        $name = $staff->name;
        $staff->delete();

        return response()->json(['success' => true, 'message' => 'کارمند "' . $name . '" با موفقیت حذف شد.']);
    }
}
