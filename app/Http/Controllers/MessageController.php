<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['content' => 'required|string|max:1000']);

        Message::create([
            'user_id'     => auth()->id() ?: null,
            'sender_name' => $request->sender_name ?? 'Anonymous',
            'content'     => $request->content,
        ]);

        return back()->with('success', 'Pesan terkirim! 💌');
    }

    public function index()
    {
        $messages = Message::latest()->get()->sortByDesc('is_pinned')->values();
        return view('pesan', compact('messages'));
    }

    public function update(Request $request, Message $message)
    {
        $request->validate(['content' => 'required|string|max:1000']);
        $message->update(['content' => $request->content]);
        return back()->with('success', 'Pesan diperbarui!');
    }

    public function reply(Request $request, Message $message)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $user = auth()->user();
        $message->update([
            'reply'         => $request->reply,
            'reply_by'      => $user->name,
            'reply_user_id' => $user->id,
        ]);
        return back()->with('success', 'Balasan terkirim!');
    }

    public function destroyReply(Message $message)
    {
        $message->update(['reply' => null, 'reply_by' => null]);
        return back()->with('success', 'Balasan dihapus!');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return back()->with('success', 'Pesan dihapus!');
    }

    public function togglePin(Message $message)
    {
        // Kalau mau pin, unpin semua dulu (hanya 1 pin aktif)
        if (!$message->is_pinned) {
            Message::where('is_pinned', true)->update(['is_pinned' => false]);
        }
        $message->update(['is_pinned' => !$message->is_pinned]);
        return back()->with('success', $message->is_pinned ? 'Pesan disematkan! 📌' : 'Sematan dilepas.');
    }
}
