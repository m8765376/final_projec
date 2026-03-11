<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $type = $request->type ?? 'inbox';

        $messages = $type === 'sent'
            ? Message::where('sender_id', $user->id)->with('receiver')->latest()->paginate(15)
            : Message::where('receiver_id', $user->id)->with('sender')->latest()->paginate(15);

        $unreadCount = Message::where('receiver_id', $user->id)->where('is_read', false)->count();

        return view('messages.index', compact('messages', 'type', 'unreadCount'));
    }

    public function create()
    {
        $user = auth()->user();
        $users = User::where('school_id', $user->school_id)
            ->where('id', '!=', $user->id)
            ->where('status', 'active')
            ->get();

        return view('messages.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $data['school_id'] = $request->user()->school_id;
        $data['sender_id'] = $request->user()->id;

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('messages', 'public');
        }

        Message::create($data);

        return redirect()->route('messages.index')
            ->with('success', 'Message sent successfully.');
    }

    public function show(Message $message)
    {
        if ($message->receiver_id === auth()->id() && !$message->is_read) {
            $message->markAsRead();
        }

        return view('messages.show', compact('message'));
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}
