<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Setting;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:messages.view'])->only(['index', 'show']);
        $this->middleware(['role.permission:message.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:message.delete'])->only(['destroy']);
    }

    // Show all messages
    public function index()
    {
        $messages = Message::where('user_id', auth()->id())
                    ->latest()
                    ->paginate(20); // paginated for modern UI

        $setting = Setting::first();

        return view('messages.index', compact('messages', 'setting'));
    }

    // Show a single message
    public function show($id)
    {
        $setting = Setting::first();

        $message = Message::with('sender')->findOrFail($id);

        // Optionally mark as read
        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return view('messages.show', compact('message', 'setting'));
    }

    // Mark all messages as read
    public function markAllRead()
    {
        auth()->user()->unreadMessages()->update(['read_at' => now()]);
        return redirect()->back()->with('success', 'All messages marked as read.');
    }
}
