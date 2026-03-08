<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function inbox()
    {
        $messages = Message::where('receiver_id', Auth::id())
            ->with('sender')
            ->latest()
            ->paginate(20);

        return view('messages.inbox', compact('messages'));
    }

    public function sent()
    {
        $messages = Message::where('sender_id', Auth::id())
            ->with('receiver')
            ->latest()
            ->paginate(20);

        return view('messages.sent', compact('messages'));
    }

    public function compose()
    {
        $schoolId = $this->getSchoolId();
        $users = User::where('school_id', $schoolId)->where('is_active', true)->where('id', '!=', Auth::id())->get();
        return view('messages.compose', compact('users'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $data = [
            'school_id' => $this->getSchoolId(),
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject' => $request->subject,
            'body' => $request->body,
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('messages', 'public');
        }

        Message::create($data);

        Notification::create([
            'school_id' => $this->getSchoolId(),
            'user_id' => $request->receiver_id,
            'title' => 'رسالة جديدة',
            'body' => 'لديك رسالة جديدة من ' . Auth::user()->name,
            'type' => 'info',
            'link' => '/messages/inbox',
        ]);

        return redirect()->route('messages.sent')->with('success', 'تم إرسال الرسالة بنجاح');
    }

    public function show(Message $message)
    {
        if ($message->receiver_id === Auth::id() && !$message->is_read) {
            $message->update(['is_read' => true, 'read_at' => now()]);
        }

        $message->load(['sender', 'receiver', 'replies.sender']);
        return view('messages.show', compact('message'));
    }

    public function reply(Request $request, Message $message)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        Message::create([
            'school_id' => $this->getSchoolId(),
            'sender_id' => Auth::id(),
            'receiver_id' => $message->sender_id,
            'subject' => 'Re: ' . $message->subject,
            'body' => $request->body,
            'parent_message_id' => $message->id,
        ]);

        return back()->with('success', 'تم الرد بنجاح');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('messages.inbox')->with('success', 'تم حذف الرسالة');
    }
}
