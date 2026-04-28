<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function getRecent()
    {
        try {
            $notifications = Notification::where('user_id', auth()->id())
                ->latest()
                ->take(5)
                ->get()
                ->map(function($notif) {
                    // Normalize link - حذف دامنه و فقط نگه داشتن path
                    $link = $notif->link;
                    if ($link && (str_starts_with($link, 'http://') || str_starts_with($link, 'https://'))) {
                        $parsed = parse_url($link);
                        $link = ($parsed['path'] ?? '/') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
                    }
                    $notif->link = $link;
                    return $notif;
                });

            $unreadCount = Notification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count();

            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching notifications: ' . $e->getMessage());
            
            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
            ]);
        }
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())
            ->findOrFail($id);

        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        // If notification has a link, redirect to it
        if ($notification->link) {
            $link = $notification->link;
            // اگه لینک URL کامل با دامنه دیگه‌ای بود، فقط path رو بگیر
            if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
                $parsed = parse_url($link);
                $link = ($parsed['path'] ?? '/') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
            }
            return redirect($link);
        }

        // Otherwise go back to notifications
        return redirect()->route('user.notifications.index');
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
