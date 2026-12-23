<?php

namespace App\Http\Controllers;

use App\Models\DirectMessage;
use App\Models\Motivasi;
use App\Models\InboxNotification;
use App\Models\User;
use Illuminate\Http\Request;

class InboxController extends Controller
{
    // Ambil user lawan bicara (selain diri sendiri)
    private function partner()
    {
        return User::where('id', '!=', auth()->id())->first();
    }

    public function index()
    {
        $me      = auth()->user();
        $partner = $this->partner();

        $dms = DirectMessage::where(function ($q) use ($me, $partner) {
                $q->where('from_user_id', $me->id)->where('to_user_id', $partner->id);
            })->orWhere(function ($q) use ($me, $partner) {
                $q->where('from_user_id', $partner->id)->where('to_user_id', $me->id);
            })
            ->with(['from', 'replyTo.from'])
            ->oldest()
            ->get();

        $pinnedDms = $dms->where('is_pinned', true)->values();

        $motivasiKirim  = Motivasi::where('from_user_id', $me->id)->where('to_user_id', $partner->id)->latest()->get();
        $motivasiTerima = Motivasi::where('from_user_id', $partner->id)->where('to_user_id', $me->id)->latest()->get();

        // Tandai semua notif sebagai sudah dibaca
        InboxNotification::where('user_id', $me->id)->where('is_read', false)->update(['is_read' => true]);

        return view('inbox', compact('dms', 'pinnedDms', 'motivasiKirim', 'motivasiTerima', 'partner'));
    }

    public function sendDm(Request $request)
    {
        $request->validate(['body' => 'required|string|max:2000']);
        $partner = $this->partner();

        $dm = DirectMessage::create([
            'from_user_id' => auth()->id(),
            'to_user_id'   => $partner->id,
            'body'         => $request->body,
            'reply_to_id'  => $request->reply_to_id ?: null,
        ]);

        InboxNotification::create([
            'user_id'   => $partner->id,
            'type'      => 'dm',
            'preview'   => \Str::limit($request->body, 60),
            'from_name' => auth()->user()->name,
            'is_read'   => false,
        ]);

        return back()->with('success', 'Pesan terkirim! 💬');
    }

    public function deleteDm(DirectMessage $dm)
    {
        abort_if($dm->from_user_id !== auth()->id(), 403);
        $dm->delete();
        return back()->with('success', 'Pesan dihapus.');
    }

    public function sendMotivasi(Request $request)
    {
        $request->validate(['body' => 'required|string|max:500']);
        $partner = $this->partner();

        Motivasi::create([
            'from_user_id' => auth()->id(),
            'to_user_id'   => $partner->id,
            'body'         => $request->body,
        ]);

        InboxNotification::create([
            'user_id'   => $partner->id,
            'type'      => 'motivasi',
            'preview'   => \Str::limit($request->body, 60),
            'from_name' => auth()->user()->name,
            'is_read'   => false,
        ]);

        return back()->with('success', 'Motivasi terkirim! 🌸');
    }

    public function deleteMotivasi(Motivasi $motivasi)
    {
        abort_if($motivasi->from_user_id !== auth()->id(), 403);
        $motivasi->delete();
        return back()->with('success', 'Motivasi dihapus.');
    }

    public function reactMotivasi(Request $request, Motivasi $motivasi)
    {
        // Hanya penerima yang bisa react
        abort_if($motivasi->to_user_id !== auth()->id(), 403);
        $request->validate(['reaction' => 'required|string|max:10']);
        // Toggle: kalau react sama → hapus, beda → ganti
        $motivasi->reaction = $motivasi->reaction === $request->reaction ? null : $request->reaction;
        $motivasi->save();
        return back()->with('success', 'Reaksi disimpan! ' . ($motivasi->reaction ?? ''));
    }

    public function unreadCount()
    {
        $count = InboxNotification::where('user_id', auth()->id())->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }

    public function pinDm(DirectMessage $dm)
    {
        if (!$dm->is_pinned) {
            $pinCount = DirectMessage::where('is_pinned', true)->count();
            if ($pinCount >= 3) {
                return back()->with('error', 'Maksimal 3 pesan yang bisa disematkan!');
            }
        }
        $dm->update(['is_pinned' => !$dm->is_pinned]);
        return back()->with('success', $dm->is_pinned ? 'Pesan disematkan! 📌' : 'Sematan dilepas.');
    }
}
