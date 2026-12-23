<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Box � Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
        .hero-msg { animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both; }
        .container { animation: fadeUp 0.75s cubic-bezier(.22,1,.36,1) 0.1s both; }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; text-decoration: none; }
        .logo span { color: #93c5fd; }
        .back-btn { background: #fdf2f8; color: #e07aaa; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.85rem; border: 1.5px solid #fbcfe8; transition: all 0.2s; }
        .back-btn:hover { background: #fbcfe8; }

        .hero-msg { background: linear-gradient(135deg, #e07aaa, #93c5fd); padding: 64px 60px; text-align: center; color: #fff; }
        .hero-msg h1 { font-family: 'Playfair Display', serif; font-size: 2.4rem; font-weight: 700; margin-bottom: 10px; }
        .hero-msg p { font-size: 0.95rem; opacity: 0.88; }

        .container { max-width: 680px; margin: 0 auto; padding: 52px 20px 72px; }

        .form-card { background: #fff; border-radius: 24px; padding: 36px; box-shadow: 0 4px 24px rgba(224,122,170,0.1); margin-bottom: 48px; border: 1px solid #fce7f3; }
        .form-card h2 { font-size: 1.05rem; font-weight: 600; margin-bottom: 20px; color: #4a3f6b; }
        .f-input { width: 100%; padding: 12px 16px; border-radius: 14px; border: 1.5px solid #fbcfe8; font-family: 'Poppins', sans-serif; font-size: 0.88rem; outline: none; margin-bottom: 12px; display: block; color: #4a3f6b; background: #fdf2f8; transition: all 0.2s; }
        .f-input:focus { border-color: #e07aaa; background: #fff; }
        textarea.f-input { resize: none; }
        .btn-send { background: #e07aaa; color: #fff; padding: 12px 30px; border-radius: 22px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.88rem; cursor: pointer; transition: background 0.2s; }
        .btn-send:hover { background: #c4527e; }

        .section-title { font-size: 1rem; font-weight: 600; color: #4a3f6b; margin-bottom: 20px; }

        .msg-card { background: #fff; border-radius: 20px; padding: 22px 26px; margin-bottom: 16px; box-shadow: 0 2px 16px rgba(224,122,170,0.07); border: 1px solid #fce7f3; }
        .msg-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .msg-sender { font-size: 0.78rem; font-weight: 600; color: #e07aaa; }
        .msg-time { font-size: 0.72rem; color: #d4b8cc; }
        .msg-content { font-size: 0.9rem; color: #4a3f6b; line-height: 1.7; }

        .reply-bubble { margin-top: 14px; background: linear-gradient(135deg, #eff6ff, #fdf2f8); border-radius: 14px; padding: 12px 16px; border-left: 3px solid #93c5fd; display: flex; gap: 10px; align-items: flex-start; }
        .reply-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 2px solid #93c5fd; }
        .reply-avatar-placeholder { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #e07aaa, #93c5fd); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; color: #fff; flex-shrink: 0; }
        .reply-bubble-content { flex: 1; }
        .reply-label { font-size: 0.68rem; font-weight: 700; color: #93c5fd; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 4px; }
        .reply-text { font-size: 0.85rem; color: #4a3f6b; line-height: 1.6; }

        .msg-actions { display: flex; gap: 8px; margin-top: 14px; }
        .btn-reply-act { background: #eff6ff; color: #3b82f6; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-reply-act:hover { background: #bfdbfe; }
        .btn-del-act { background: #fff0f0; color: #e07aaa; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-del-act:hover { background: #fecdd3; }

        .reply-form { margin-top: 12px; background: #fdf2f8; border-radius: 14px; padding: 14px 16px; }
        .reply-form textarea { width: 100%; padding: 10px 13px; border: 1.5px solid #fbcfe8; border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 0.83rem; outline: none; resize: none; color: #4a3f6b; background: #fff; margin-bottom: 10px; }
        .reply-form textarea:focus { border-color: #93c5fd; }
        .btn-send-reply { background: #93c5fd; color: #fff; padding: 7px 18px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.78rem; cursor: pointer; }
        .btn-send-reply:hover { background: #60a5fa; }
        .btn-cancel-reply { background: none; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; color: #c4b5d4; cursor: pointer; margin-left: 8px; }
        .btn-edit-act { background: #fdf4ff; color: #a855f7; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-edit-act:hover { background: #e9d5ff; }
        .edit-form { margin-top: 12px; background: #fdf4ff; border-radius: 14px; padding: 14px 16px; }
        .edit-form textarea { width: 100%; padding: 10px 13px; border: 1.5px solid #e9d5ff; border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 0.83rem; outline: none; resize: none; color: #4a3f6b; background: #fff; margin-bottom: 10px; }
        .edit-form textarea:focus { border-color: #a855f7; }
        .btn-save-edit { background: #a855f7; color: #fff; padding: 7px 18px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.78rem; cursor: pointer; }
        .btn-save-edit:hover { background: #9333ea; }

        /* Modal pilihan hapus */
        .modal-overlay { display: none; position: fixed; inset: 0; z-index: 400; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal-bg { position: absolute; inset: 0; background: rgba(74,63,107,0.3); backdrop-filter: blur(2px); }
        .modal-box { position: relative; background: #fff; border-radius: 24px; padding: 32px 36px; width: 90%; max-width: 360px; box-shadow: 0 16px 60px rgba(74,63,107,0.16); text-align: center; }
        .modal-icon { font-size: 2rem; margin-bottom: 12px; }
        .modal-title { font-weight: 700; color: #4a3f6b; font-size: 1rem; margin-bottom: 6px; }
        .modal-sub { font-size: 0.82rem; color: #9b8bb0; margin-bottom: 24px; line-height: 1.5; }
        .modal-actions { display: flex; flex-direction: column; gap: 10px; }
        .btn-choice-msg { background: #fff0f0; color: #e07aaa; padding: 11px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.85rem; font-weight: 600; cursor: pointer; width: 100%; transition: background 0.2s; }
        .btn-choice-msg:hover { background: #fecdd3; }
        .btn-choice-reply { background: #eff6ff; color: #3b82f6; padding: 11px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.85rem; font-weight: 600; cursor: pointer; width: 100%; transition: background 0.2s; }
        .btn-choice-reply:hover { background: #bfdbfe; }
        .btn-cancel-modal { background: none; border: none; font-family: 'Poppins', sans-serif; font-size: 0.82rem; color: #c4b5d4; cursor: pointer; margin-top: 4px; }
        .btn-ig { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); color: #fff; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; }
        .btn-ig:hover { opacity: 0.85; }
        .btn-pin-act { background: #fffbeb; color: #f59e0b; padding: 6px 14px; border-radius: 10px; border: none; font-family: 'Poppins', sans-serif; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-pin-act:hover { background: #fde68a; }
        .btn-pin-act.pinned { background: #fde68a; color: #d97706; }
        .pinned-card { background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 2px solid #fde68a; border-radius: 20px; padding: 22px 26px; margin-bottom: 24px; box-shadow: 0 4px 20px rgba(245,158,11,0.15); }
        .pinned-label { font-size: 0.72rem; font-weight: 700; color: #f59e0b; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
        body.dark .pinned-card { background: linear-gradient(135deg, #2d2a1a, #2d2a1a); border-color: #78350f; }
        body.dark .btn-pin-act { background: #2d2a1a; }

        .empty { text-align: center; color: #d4b8cc; font-size: 0.88rem; padding: 40px 0; font-style: italic; }

        .toast { position: fixed; top: 24px; right: 24px; background: #4a3f6b; color: #fff; padding: 12px 22px; border-radius: 14px; font-size: 0.83rem; font-weight: 500; z-index: 999; box-shadow: 0 6px 24px rgba(74,63,107,0.22); opacity: 0; transform: translateY(-10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }

        footer { background: #2d2640; color: #a89fc0; padding: 30px 48px; text-align: center; font-size: 0.83rem; }

        @media (max-width: 768px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.6rem; }
            .hero-msg { padding: 40px 20px; }
            .hero-msg h1 { font-size: 1.8rem; }
            .container { padding: 32px 16px 60px; }
            .form-card { padding: 24px 20px; }
            .msg-card { padding: 16px 18px; }
            footer { padding: 24px 20px; }
        }
        /* Dark Mode */
        body.dark { background: #1a1625; color: #f0e6ff; }
        body.dark nav { background: linear-gradient(135deg, #2d2640 0%, #1e2a3a 100%); }
        body.dark .form-card { background: #2d2640; border-color: #3d3456; }
        body.dark .form-card h2 { color: #f0e6ff; }
        body.dark .f-input { background: #1a1625; border-color: #3d3456; color: #f0e6ff; }
        body.dark .f-input:focus { background: #2d2640; }
        body.dark .msg-card { background: #2d2640; border-color: #3d3456; }
        body.dark .msg-content { color: #f0e6ff; }
        body.dark .msg-time { color: #6b5f8a; }
        body.dark .reply-bubble { background: linear-gradient(135deg, #1e2a3a, #2d2640); }
        body.dark .reply-text { color: #f0e6ff; }
        body.dark .reply-form { background: #1a1625; }
        body.dark .reply-form textarea { background: #2d2640; border-color: #3d3456; color: #f0e6ff; }
        body.dark .edit-form { background: #1e1b2e; }
        body.dark .edit-form textarea { background: #2d2640; border-color: #4a3f6b; color: #f0e6ff; }
        body.dark .section-title { color: #f0e6ff; }
        body.dark .modal-box { background: #2d2640; }
        body.dark .modal-title { color: #f0e6ff; }
        body.dark footer { background: #0f0d1a; }
        .dark-toggle { background: none; border: 1.5px solid #fbcfe8; border-radius: 20px; padding: 7px 14px; font-size: 0.85rem; cursor: pointer; color: #e07aaa; font-family: 'Poppins', sans-serif; font-weight: 600; }
        body.dark .dark-toggle { border-color: #4a3f6b; color: #c4b5d4; }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">our<span>.keepsake</span></a>
    <div style="display:flex;gap:8px;align-items:center;">
        <button class="dark-toggle" onclick="toggleDark()" id="dark-btn">🌙</button>
        @auth
        <a href="/inbox" style="text-decoration:none;background:#fdf2f8;border:1.5px solid #fbcfe8;border-radius:20px;padding:8px 16px;font-size:0.85rem;font-weight:600;color:#e07aaa;display:inline-flex;align-items:center;gap:6px;position:relative;">&#128140; Inbox <span class="notif-badge" style="display:none;position:absolute;top:-6px;right:-6px;background:#e07aaa;color:#fff;border-radius:50%;width:18px;height:18px;font-size:0.65rem;font-weight:700;align-items:center;justify-content:center;"></span></a>
        @endauth
        <a href="/" class="back-btn">&#8592; Back</a>
    </div>
</nav>

@if(session('success'))
<div class="toast" id="toast">{{ session('success') }}</div>
@endif

<div class="hero-msg">
    <h1>💌 The Message Box</h1>
    <p>Got something to say? Leave a little message for us.</p>
</div>

<div class="container">

    <div class="form-card">
        <h2>Write a message ✍️</h2>
        <form action="{{ route('messages.store') }}" method="POST">
            @csrf
            <input type="text" name="sender_name" placeholder="Your name (optional)" class="f-input">
            <textarea name="content" rows="4" placeholder="Write something here..." required class="f-input"></textarea>
            <button type="submit" class="btn-send">Kirim 💌</button>
        </form>
    </div>

    <div class="section-title">Messages ({{ $messages->count() }}) 💬</div>

    @php $pinned = $messages->firstWhere('is_pinned', true); @endphp
    @if($pinned)
    <div class="pinned-card">
        <div class="pinned-label">📌 Pesan Disematkan</div>
        <div class="msg-meta">
            <span class="msg-sender">{{ $pinned->sender_name ?: 'Anonymous' }}</span>
            <span class="msg-time">{{ $pinned->created_at->diffForHumans() }}</span>
        </div>
        <div class="msg-content">{{ $pinned->content }}</div>

        @if($pinned->reply)
        @php $replier = \App\Models\User::where('name', $pinned->reply_by)->first(); @endphp
        <div class="reply-bubble" style="margin-top:12px;">
            @if($replier && $replier->avatar)
                <img src="{{ Storage::url($replier->avatar) }}" class="reply-avatar">
            @else
                <div class="reply-avatar-placeholder">{{ strtoupper(substr($pinned->reply_by ?? 'R', 0, 1)) }}</div>
            @endif
            <div class="reply-bubble-content">
                <div class="reply-label">{{ $replier ? ($replier->display_name ?: $replier->name) : ($pinned->reply_by ?? 'Reply') }}</div>
                <div class="reply-text">{{ $pinned->reply }}</div>
                @auth
                @if(auth()->id() === $pinned->reply_user_id)
                <button onclick="toggleEl('reply-form-pinned-{{ $pinned->id }}')" style="margin-top:8px;" class="btn-edit-act">✏️ Edit Balasan</button>
                @endif
                @endauth
            </div>
        </div>
        @endif

        @auth
        <div class="msg-actions" style="margin-top:14px;">
            <button onclick="toggleEl('reply-form-pinned-{{ $pinned->id }}')" class="btn-reply-act">💬 Balas</button>
            <form action="/messages/{{ $pinned->id }}/pin" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="btn-pin-act pinned">📌 Lepas Sematan</button>
            </form>
        </div>
        <div id="reply-form-pinned-{{ $pinned->id }}" style="display:none;">
            <div class="reply-form">
                <form action="/messages/{{ $pinned->id }}/reply" method="POST">
                    @csrf @method('PATCH')
                    <textarea name="reply" rows="3" placeholder="Tulis balasan..." required>{{ $pinned->reply }}</textarea>
                    <button type="submit" class="btn-send-reply">Kirim Balasan</button>
                    <button type="button" onclick="toggleEl('reply-form-pinned-{{ $pinned->id }}')" class="btn-cancel-reply">Batal</button>
                </form>
            </div>
        </div>
        @endauth
    </div>
    @endif

    @forelse($messages as $msg)
    <div class="msg-card">
        <div class="msg-meta">
            <span class="msg-sender">{{ $msg->sender_name ?: 'Anonymous' }}</span>
            <span class="msg-time">{{ $msg->created_at->diffForHumans() }}</span>
        </div>
        <div class="msg-content">{{ $msg->content }}</div>

        @if($msg->reply)
        @php $replier = \App\Models\User::where('name', $msg->reply_by)->first(); @endphp
        <div class="reply-bubble">
            @if($replier && $replier->avatar)
                <img src="{{ Storage::url($replier->avatar) }}" class="reply-avatar">
            @else
                <div class="reply-avatar-placeholder">{{ strtoupper(substr($msg->reply_by ?? 'R', 0, 1)) }}</div>
            @endif
            <div class="reply-bubble-content">
                <div class="reply-label">{{ $replier ? ($replier->display_name ?: $replier->name) : ($msg->reply_by ?? 'Reply') }}</div>
                <div class="reply-text">{{ $msg->reply }}</div>
                @auth
                @if(auth()->id() === $msg->reply_user_id)
                <button onclick="toggleEl('reply-form-{{ $msg->id }}')" style="margin-top:8px;" class="btn-edit-act" style="font-size:0.7rem;">✏️ Edit Balasan</button>
                @endif
                @endauth
            </div>
        </div>
        @endif

        @auth
        <div class="msg-actions">
            @if(auth()->id() === $msg->user_id)
                <button onclick="toggleEl('edit-form-{{ $msg->id }}')" class="btn-edit-act">✏️ Edit</button>
            @endif
            <button onclick="toggleEl('reply-form-{{ $msg->id }}')" class="btn-reply-act">💬 Balas</button>
            <button type="button" class="btn-ig" onclick="downloadStory(this)"
                data-sender="{{ $msg->sender_name ?: 'Anonymous' }}"
                data-content="{{ $msg->content }}"
                data-reply="{{ $msg->reply }}">📸 Story</button>
            <form action="/messages/{{ $msg->id }}/pin" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="btn-pin-act {{ $msg->is_pinned ? 'pinned' : '' }}">{{ $msg->is_pinned ? '📌 Disematkan' : '📌 Sematkan' }}</button>
            </form>
            @if($msg->reply)
                <button onclick="openDeleteModal({{ $msg->id }})" class="btn-del-act">🗑 Hapus</button>
            @else
                <form action="/messages/{{ $msg->id }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus pesan ini?')" class="btn-del-act">🗑 Hapus</button>
                </form>
            @endif
        </div>

        <div id="edit-form-{{ $msg->id }}" style="display:none;">
            <div class="edit-form">
                <form action="/messages/{{ $msg->id }}" method="POST">
                    @csrf @method('PATCH')
                    <textarea name="content" rows="3" required>{{ $msg->content }}</textarea>
                    <button type="submit" class="btn-save-edit">Simpan</button>
                    <button type="button" onclick="toggleEl('edit-form-{{ $msg->id }}')" class="btn-cancel-reply">Batal</button>
                </form>
            </div>
        </div>

        <div id="reply-form-{{ $msg->id }}" style="display:none;">
            <div class="reply-form">
                <form action="/messages/{{ $msg->id }}/reply" method="POST">
                    @csrf @method('PATCH')
                    <textarea name="reply" rows="3" placeholder="Tulis balasan..." required>{{ $msg->reply }}</textarea>
                    @if($msg->reply && auth()->user()->name === $msg->reply_by)
                        {{-- edit reply mode --}}
                    @endif
                    <button type="submit" class="btn-send-reply">Kirim Balasan</button>
                    <button type="button" onclick="toggleEl('reply-form-{{ $msg->id }}')" class="btn-cancel-reply">Batal</button>
                </form>
            </div>
        </div>

        {{-- Hidden forms untuk modal hapus --}}
        <form id="form-del-msg-{{ $msg->id }}" action="/messages/{{ $msg->id }}" method="POST" style="display:none;">
            @csrf @method('DELETE')
        </form>
        <form id="form-del-reply-{{ $msg->id }}" action="/messages/{{ $msg->id }}/reply" method="POST" style="display:none;">
            @csrf @method('DELETE')
        </form>
        @endauth
    </div>
    @empty
    <div class="empty">Belum ada pesan. Jadilah yang pertama! 🌸</div>
    @endforelse

</div>

{{-- Modal pilihan hapus --}}
<div class="modal-overlay" id="modal-delete">
    <div class="modal-bg" onclick="closeDeleteModal()"></div>
    <div class="modal-box">
        <div class="modal-icon">🗑️</div>
        <div class="modal-title">Hapus apa?</div>
        <div class="modal-sub">Pilih yang ingin dihapus — komentar atau balasannya saja.</div>
        <div class="modal-actions">
            <button onclick="submitDel('msg')" class="btn-choice-msg">🗑 Hapus Komentar</button>
            <button onclick="submitDel('reply')" class="btn-choice-reply">✕ Hapus Balasan Saja</button>
            <button onclick="closeDeleteModal()" class="btn-cancel-modal">Batal</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<div id="story-template" style="position:fixed;top:-9999px;left:-9999px;width:1080px;height:1920px;background:linear-gradient(160deg,#fdf6ff 0%,#fce7f3 40%,#e0f2fe 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:120px 80px;font-family:'Poppins',sans-serif;">
    <!-- bubble card -->
    <div style="background:rgba(255,255,255,0.75);backdrop-filter:blur(12px);border-radius:56px;padding:80px 90px;width:100%;box-shadow:0 24px 80px rgba(224,122,170,0.18);border:2px solid rgba(255,255,255,0.9);">
        <div style="font-size:56px;margin-bottom:36px;text-align:center;">💌</div>
        <div id="s-sender" style="font-size:34px;color:#c4b5d4;margin-bottom:28px;text-align:center;letter-spacing:1px;"></div>
        <div id="s-msg" style="font-size:54px;color:#4a3f6b;text-align:center;line-height:1.65;font-weight:600;"></div>
    </div>
    <!-- reply bubble -->
    <div id="s-reply" style="display:none;margin-top:48px;background:rgba(255,255,255,0.65);backdrop-filter:blur(8px);border-radius:40px;padding:48px 72px;width:100%;border:2px solid rgba(147,197,253,0.4);">
        <div style="font-size:28px;color:#93c5fd;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;">reply</div>
        <div id="s-reply-text" style="font-size:44px;color:#4a3f6b;line-height:1.6;"></div>
    </div>
    <!-- branding -->
    <div style="position:absolute;bottom:110px;display:flex;flex-direction:column;align-items:center;gap:10px;">
        <div style="font-size:38px;color:#e07aaa;font-weight:700;letter-spacing:3px;">our.keepsake</div>
        <div style="width:60px;height:3px;background:linear-gradient(90deg,#e07aaa,#93c5fd);border-radius:4px;"></div>
    </div>
</div>
<footer style="background:#2d2640;color:#a89fc0;padding:30px 48px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;font-size:0.85rem;"><div style="font-family:'Playfair Display',serif;font-style:italic;color:#f9a8d4;font-size:1.3rem;">our<span style="color:#93c5fd;">.keepsake</span></div><div style="display:flex;gap:24px;"><a href="https://www.instagram.com/adventuraven" style="color:#a89fc0;text-decoration:none;">@adventuraven</a><a href="https://www.instagram.com/chezzyv._" style="color:#a89fc0;text-decoration:none;">@chezzyv._</a></div><p>&copy; 2026 Our Keepsake. LOVE Y'ALL.</p></footer>

<script>
    var currentMsgId = null;

    function toggleEl(id) {
        var el = document.getElementById(id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }

    function openDeleteModal(id) {
        currentMsgId = id;
        document.getElementById('modal-delete').classList.add('open');
    }

    function closeDeleteModal() {
        document.getElementById('modal-delete').classList.remove('open');
        currentMsgId = null;
    }

    function submitDel(type) {
        if (!currentMsgId) return;
        var formId = type === 'msg' ? 'form-del-msg-' + currentMsgId : 'form-del-reply-' + currentMsgId;
        document.getElementById(formId).submit();
    }

    var toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => toast.classList.remove('show'), 3100);
    }

    // Notif badge polling
    function fetchNotif() {
        fetch('/inbox/unread').then(r => r.json()).then(data => {
            var badge = document.getElementById('notif-badge');
            if (!badge) return;
            if (data.count > 0) { badge.textContent = data.count; badge.style.display = 'inline-flex'; }
            else { badge.style.display = 'none'; }
        }).catch(() => {});
    }
    fetchNotif();
    setInterval(fetchNotif, 15000);

    function toggleDark() {
        document.body.classList.toggle('dark');
        localStorage.setItem('dark', document.body.classList.contains('dark') ? '1' : '0');
        document.getElementById('dark-btn').textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
    }
    if (localStorage.getItem('dark') === '1') {
        document.body.classList.add('dark');
        document.getElementById('dark-btn').textContent = '☀️';
    }

    // Preserve scroll
    var savedScroll = sessionStorage.getItem('pesan_scroll');
    if (savedScroll) { window.scrollTo(0, parseInt(savedScroll)); sessionStorage.removeItem('pesan_scroll'); }
    document.querySelectorAll('form').forEach(function(f) {
        f.addEventListener('submit', function() { sessionStorage.setItem('pesan_scroll', window.scrollY); });
    });

    function downloadStory(btn) {
        const sender = btn.dataset.sender;
        const content = btn.dataset.content;
        const reply = btn.dataset.reply;
        document.getElementById('s-sender').textContent = 'dari: ' + sender;
        document.getElementById('s-msg').textContent = content;
        const replyEl = document.getElementById('s-reply');
        const replyText = document.getElementById('s-reply-text');
        if (reply) { replyEl.style.display = 'block'; replyText.textContent = reply; }
        else { replyEl.style.display = 'none'; }
        html2canvas(document.getElementById('story-template'), { width: 1080, height: 1920, scale: 1 }).then(canvas => {
            const a = document.createElement('a');
            a.download = 'our-keepsake-story.png';
            a.href = canvas.toDataURL('image/png');
            a.click();
        });
    }
</script>

@auth
@include('partials.notif')
@endauth
</body>
</html>
