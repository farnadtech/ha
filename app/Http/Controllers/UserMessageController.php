<?php

namespace App\Http\Controllers;

use App\Models\AdminMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = AdminMessage::active()
            ->forUser($user)
            ->with('creator')
            ->latest();

        // Filter by read/unread
        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->whereDoesntHave('readers', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            } elseif ($request->status === 'read') {
                $query->whereHas('readers', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            }
        }

        $messages = $query->paginate(20);

        $unreadCount = AdminMessage::active()
            ->forUser($user)
            ->whereDoesntHave('readers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->count();

        return view('messages.index', compact('messages', 'unreadCount'));
    }

    public function show(AdminMessage $message)
    {
        $user = Auth::user();
        
        // Check if user can view this message
        if (!$message->isActive() || !$message->forUser($user)->exists()) {
            abort(403);
        }

        // Mark as read
        $message->markAsRead($user);

        $message->load('creator');

        return view('messages.show', compact('message'));
    }

    public function markAllRead()
    {
        $user = Auth::user();
        
        $unreadMessages = AdminMessage::active()
            ->forUser($user)
            ->whereDoesntHave('readers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->get();

        foreach ($unreadMessages as $message) {
            $message->markAsRead($user);
        }

        return response()->json(['success' => true]);
    }
}
