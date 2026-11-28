<?php

namespace App\Http\Controllers;


use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Display notifications belonging to the logged-in user
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->get();

        $unreadCount = auth()->user()
            ->notifications()
            ->where('is_read', false)
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    // Mark one notification as read
    public function markAsRead($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->update([
            'is_read' => true
        ]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    // Mark all notifications as read
    public function markAllAsRead()
    {
        auth()->user()
            ->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
    // Delete all notifications belonging to the logged-in user.
public function clearAll()
{
    auth()->user()
        ->notifications()
        ->delete();

    return redirect()
        ->route('notifications.index')
        ->with('success', 'All notification history has been cleared.');
}
}
