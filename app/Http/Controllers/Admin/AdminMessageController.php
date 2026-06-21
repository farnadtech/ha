<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = AdminMessage::with('creator')->latest();

        // Filter by audience
        if ($request->filled('audience')) {
            $query->where('target_audience', $request->audience);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
            } elseif ($request->status === 'expired') {
                $query->where(function($q) {
                    $q->where('is_active', false)
                      ->orWhere('expires_at', '<=', now());
                });
            }
        }

        $messages = $query->paginate(20);

        return view('admin.messages.index', compact('messages'));
    }

    public function create()
    {
        return view('admin.messages.create');
    }

    public function store(Request $request)
    {
        // Convert Persian date to Gregorian before validation
        if ($request->filled('expires_at')) {
            $persianDate = $request->input('expires_at');
            if (preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})\s+(\d{1,2}):(\d{1,2})$/', $persianDate, $matches)) {
                $jy = (int)$matches[1];
                $jm = (int)$matches[2];
                $jd = (int)$matches[3];
                $hour = (int)$matches[4];
                $minute = (int)$matches[5];
                $gregorian = \Morilog\Jalali\CalendarUtils::toGregorian($jy, $jm, $jd);
                $gregorianDate = sprintf('%04d-%02d-%02d %02d:%02d:00', $gregorian[0], $gregorian[1], $gregorian[2], $hour, $minute);
                $request->merge(['expires_at' => $gregorianDate]);
            }
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'target_audience' => 'required|in:all,buyers,sellers',
            'priority' => 'required|in:low,normal,high',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $message = AdminMessage::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'target_audience' => $validated['target_audience'],
            'priority' => $validated['priority'],
            'expires_at' => $validated['expires_at'] ?? null,
            'created_by' => Auth::id(),
        ]);

        // Create notifications for target users
        $targetUsers = $this->getTargetUsers($validated['target_audience']);
        $messageLink = route('user.messages.show', $message);
        
        foreach ($targetUsers as $userId) {
            try {
                \App\Models\Notification::create([
                    'user_id' => $userId,
                    'type' => 'admin_message',
                    'title' => 'پیام جدید از مدیریت: ' . $validated['title'],
                    'message' => \Str::limit($validated['message'], 100),
                    'icon' => 'campaign',
                    'color' => $validated['priority'] === 'high' ? 'red' : ($validated['priority'] === 'normal' ? 'blue' : 'gray'),
                    'link' => $messageLink,
                    'is_read' => false,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to create admin message notification for user ' . $userId . ': ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.messages.index')
            ->with('success', 'پیام با موفقیت ارسال شد.');
    }

    public function show(AdminMessage $message)
    {
        $message->load('creator');
        
        $readers = $message->readers()->withPivot('read_at')->latest('pivot_read_at')->paginate(20);

        return view('admin.messages.show', compact('message', 'readers'));
    }

    public function toggle(AdminMessage $message)
    {
        $message->update(['is_active' => !$message->is_active]);

        return back()->with('success', $message->is_active ? 'پیام فعال شد.' : 'پیام غیرفعال شد.');
    }

    public function destroy(AdminMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'پیام با موفقیت حذف شد.');
    }

    /**
     * Get target user IDs based on audience
     */
    private function getTargetUsers(string $audience)
    {
        $query = User::query();
        
        switch ($audience) {
            case 'sellers':
                $query->where(function($q) {
                    $q->where('role', 'seller')
                      ->orWhere('seller_status', 'approved');
                });
                break;
            case 'buyers':
                $query->where('role', '!=', 'admin')
                      ->where(function($q) {
                          $q->where('role', 'buyer')
                            ->orWhere(function($q2) {
                                $q2->where('role', '!=', 'seller')
                                     ->where('seller_status', '!=', 'approved');
                            });
                      });
                break;
            case 'all':
            default:
                $query->where('role', '!=', 'admin');
                break;
        }
        
        return $query->pluck('id');
    }
}
