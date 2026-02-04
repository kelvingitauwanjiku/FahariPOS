<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Show all notifications
    public function index()
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->get();
        $setting = Setting::first();

        return view('notifications.index', compact('notifications', 'setting'));
    }

    // Mark all as read
    public function markAllRead()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
}
