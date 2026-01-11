<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            // Admin: Get list of users who have messaged or been messaged
            $conversations = User::whereHas('sentMessages', function($q) {
                    $q->where('receiver_id', auth()->id());
                })
                ->orWhereHas('receivedMessages', function($q) {
                     $q->where('sender_id', auth()->id());
                })
                ->withCount(['sentMessages as unread_count' => function($q) {
                    $q->where('receiver_id', auth()->id())->whereNull('read_at');
                }])
                ->get();
                
            return Inertia::render('Admin/Messages/Index', [
                'conversations' => $conversations
            ]);
        } else {
            // Client: Direct chat with Admin (assumed first admin for now or general support)
            // Just redirect to the show page with specific admin or generic view
            $admin = User::role('admin')->first(); 
            if (!$admin) return redirect()->back()->with('error', 'No admin available.');
            
            return redirect()->route('messages.show', $admin->id);
            // OR render a simple chat view directly if we treat it as "Contact Support"
        }
    }

    public function show(User $otherUser)
    {
        $messages = Message::where(function($q) use ($otherUser) {
                $q->where('sender_id', auth()->id())->where('receiver_id', $otherUser->id);
            })
            ->orWhere(function($q) use ($otherUser) {
                $q->where('sender_id', $otherUser->id)->where('receiver_id', auth()->id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark as read
        Message::where('sender_id', $otherUser->id)
            ->where('receiver_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return Inertia::render('Messages/Show', [
            'otherUser' => $otherUser,
            'messages' => $messages
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
        ]);

        return redirect()->back(); // Inertia handles reload
    }
}
