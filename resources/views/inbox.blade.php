<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox — Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; text-decoration: none; }
        .logo span { color: #93c5fd; }
        .back-btn { background: #fdf2f8; color: #e07aaa; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.85rem; border: 1.5px solid #fbcfe8; transition: all 0.2s; }
        .back-btn:hover { background: #fbcfe8; }

        .hero { background: linear-gradient(135deg, #e07aaa, #93c5fd); padding: 48px 60px; text-align: center; color: #fff; }
        .hero h1 { font-family: 'Playfair Display', serif; font-size: 2.2rem; margin-bottom: 6px; }
        .hero p { font-size: 0.92rem; opacity: 0.88; }

        .container { max-width: 760px; margin: 0 auto; padding: 44px 20px 80px; }

        /* Tabs */
        .tabs { display: flex; gap: 10px; margin-bottom: 32px; background: #fff; border-radius: 20px; padding: 6px; box-shadow: 0 2px 12px rgba(224,122,170,0.08); }
        .tab-btn { flex: 1; padding: 11px; border: none; border-radius: 14px; font-family: 'Poppins', sans-serif; font-size: 0.88rem; font-weight: 600; cursor: pointer; transition: all 0.2s; background: none; color: #9b8bb0; }
        .tab-btn.active { background: linear-gradient(135deg, #e07aaa, #f9a8d4); color: #fff; box-shadow: 0 4px 12px rgba(224,122,170,0.3); }
        .tab-btn.active.blue { background: linear-gradient(135deg, #60a5fa, #93c5fd); box-shadow: 0 4px 12px rgba(147,197,253,0.4); }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Chat DM */
        .chat-wrap { background: #fff; border-radius: 24px; box-shadow: 0 4px 24px rgba(224,122,170,0.08); border: 1px solid #fce7f3; overflow: hidden; }
        .chat-header { padding: 18px 24px; border-bottom: 1px solid #fce7f3; display: flex; align-items: center; gap: 12px; }
        .chat-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #e07aaa, #93c5fd); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 1rem; flex-shrink: 0; }
        .chat-partner-name { font-weight: 600; font-size: 0.95rem; color: #4a3f6b; }
        .chat-partner-sub { font-size: 0.75rem; color: #c4b5d4; }

        .chat-body { padding: 20px 24px; max-height: 460px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; }
        .chat-body::-webkit-scrollbar { width: 4px; }
        .chat-body::-webkit-scrollbar-thumb { background: #fbcfe8; border-radius: 4px; }

        .bubble-wrap { display: flex; flex-direction: column; }
        .bubble-wrap.me { align-items: flex-end; }
        .bubble-wrap.them { align-items: flex-start; }

        .bubble { max-width: 72%; padding: 11px 16px; border-radius: 18px; font-size: 0.88rem; line-height: 1.6; position: relative; }
        .bubble.me { background: linear-gradient(135deg, #e07aaa, #f9a8d4); color: #fff; border-bottom-right-radius: 4px; }
        .bubble.them { background: #f3f0f8; color: #4a3f6b; border-bottom-left-radius: 4px; }

        .bubble-reply-preview { font-size: 0.75rem; opacity: 0.75; border-left: 2px solid rgba(255,255,255,0.5); padding-left: 8px; margin-bottom: 6px; }
        .bubble.them .bubble-reply-preview { border-left-color: #e07aaa; }

        .bubble-meta { font-size: 0.68rem; color: #c4b5d4; margin-top: 4px; display: flex; align-items: center; gap: 8px; }
        .bubble-wrap.me .bubble-meta { justify-content: flex-end; }

        .btn-reply-dm { background: none; border: none; font-size: 0.7rem; color: #93c5fd; cursor: pointer; font-family: 'Poppins', sans-serif; padding: 0; }
        .btn-del-dm { background: none; border: none; font-size: 0.7rem; color: #f9a8d4; cursor: pointer; font-family: 'Poppins', sans-serif; padding: 0; }
        .btn-pin-dm { background: none; border: none; font-size: 0.7rem; color: #f59e0b; cursor: pointer; font-family: 'Poppins', sans-serif; padding: 0; }
        .pinned-dm-wrap { position: sticky; top: 0; z-index: 10; background: inherit; padding: 10px 16px 0; margin: 0 0 4px; }
        .pinned-dm-banner { background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1.5px solid #fde68a; border-radius: 14px; padding: 10px 14px; margin-bottom: 6px; display: flex; align-items: flex-start; gap: 10px; }
        .pinned-dm-banner-label { font-size: 0.65rem; font-weight: 700; color: #f59e0b; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 3px; }
        .pinned-dm-banner-body { font-size: 0.83rem; color: #4a3f6b; line-height: 1.5; }
        body.dark .pinned-dm-wrap { background: #2d2640; }
        body.dark .pinned-dm-banner { background: linear-gradient(135deg, #2d2a1a, #332d10); border-color: #78350f; }
        body.dark .pinned-dm-banner-body { color: #f0e6ff; }

        .reply-preview-bar { background: #fdf2f8; border-left: 3px solid #e07aaa; padding: 8px 14px; margin: 0 24px 0; border-radius: 0 10px 10px 0; font-size: 0.78rem; color: #9b8bb0; display: none; align-items: center; justify-content: space-between; }
        .reply-preview-bar.show { display: flex; }

        .chat-input { padding: 16px 24px; border-top: 1px solid #fce7f3; display: flex; gap: 10px; align-items: flex-end; }
        .chat-input textarea { flex: 1; padding: 11px 16px; border: 1.5px solid #fbcfe8; border-radius: 16px; font-family: 'Poppins', sans-serif; font-size: 0.88rem; outline: none; resize: none; color: #4a3f6b; background: #fdf2f8; transition: border 0.2s; max-height: 100px; }
        .chat-input textarea:focus { border-color: #e07aaa; background: #fff; }
        .btn-send-dm { background: linear-gradient(135deg, #e07aaa, #f9a8d4); color: #fff; border: none; border-radius: 14px; padding: 11px 20px; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.85rem; cursor: pointer; white-space: nowrap; }
        .btn-send-dm:hover { opacity: 0.9; }

        .emoji-picker { position: absolute; bottom: 70px; left: 24px; background: #fff; border-radius: 20px; padding: 14px; box-shadow: 0 8px 32px rgba(74,63,107,0.18); border: 1px solid #fce7f3; display: none; z-index: 50; width: 300px; }
        .emoji-picker.open { display: block; }
        .emoji-grid { display: flex; flex-wrap: wrap; gap: 4px; }
        .emoji-grid button { background: none; border: none; font-size: 1.3rem; cursor: pointer; border-radius: 8px; padding: 4px 5px; transition: background 0.15s; line-height: 1; }
        .emoji-grid button:hover { background: #fdf2f8; }
        .emoji-section-label { font-size: 0.68rem; font-weight: 700; color: #c4b5d4; letter-spacing: 1px; text-transform: uppercase; margin: 8px 0 4px; }
        .btn-emoji-toggle { background: none; border: none; font-size: 1.3rem; cursor: pointer; padding: 6px; border-radius: 10px; transition: background 0.15s; line-height: 1; flex-shrink: 0; }
        .btn-emoji-toggle:hover { background: #fdf2f8; }

        .empty-chat { text-align: center; color: #d4b8cc; font-size: 0.88rem; padding: 48px 0; font-style: italic; }

        /* Motivasi */
        .moti-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .moti-col-title { font-size: 0.82rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #c4b5d4; margin-bottom: 14px; }

        .moti-form { background: #fff; border-radius: 20px; padding: 22px; box-shadow: 0 4px 20px rgba(224,122,170,0.08); border: 1px solid #fce7f3; margin-bottom: 20px; }
        .moti-form textarea { width: 100%; padding: 11px 14px; border: 1.5px solid #fbcfe8; border-radius: 14px; font-family: 'Poppins', sans-serif; font-size: 0.85rem; outline: none; resize: none; color: #4a3f6b; background: #fdf2f8; margin-bottom: 10px; }
        .moti-form textarea:focus { border-color: #93c5fd; background: #fff; }
        .btn-send-moti { background: linear-gradient(135deg, #60a5fa, #93c5fd); color: #fff; border: none; border-radius: 12px; padding: 9px 22px; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.83rem; cursor: pointer; }

        .moti-card { background: #fff; border-radius: 16px; padding: 16px 18px; margin-bottom: 12px; box-shadow: 0 2px 12px rgba(224,122,170,0.06); border: 1px solid #fce7f3; position: relative; }
        .moti-card.received { background: linear-gradient(135deg, #fffbf0, #fff9f0); border-color: #fde68a; }
        .moti-body { font-size: 0.88rem; color: #4a3f6b; line-height: 1.7; margin-bottom: 8px; }
        .moti-meta { font-size: 0.7rem; color: #c4b5d4; display: flex; justify-content: space-between; align-items: center; }
        .btn-del-moti { background: none; border: none; font-size: 0.7rem; color: #f9a8d4; cursor: pointer; font-family: 'Poppins', sans-serif; }
        .moti-empty { font-size: 0.82rem; color: #d4b8cc; font-style: italic; text-align: center; padding: 20px 0; }
        .star-deco { font-size: 1.1rem; margin-right: 4px; }
        .react-bar { display: flex; gap: 6px; margin-top: 10px; flex-wrap: wrap; }
        .react-btn { background: #fff; border: 1.5px solid #fde68a; border-radius: 20px; padding: 4px 10px; font-size: 0.85rem; cursor: pointer; transition: all 0.15s; font-family: 'Poppins', sans-serif; line-height: 1; }
        .react-btn:hover { background: #fef9c3; transform: scale(1.15); }
        .react-btn.picked { background: #fef9c3; border-color: #f59e0b; box-shadow: 0 2px 8px rgba(245,158,11,0.25); }

        /* Toast */
        .toast { position: fixed; top: 24px; right: 24px; background: #4a3f6b; color: #fff; padding: 12px 22px; border-radius: 14px; font-size: 0.83rem; font-weight: 500; z-index: 999; box-shadow: 0 6px 24px rgba(74,63,107,0.22); opacity: 0; transform: translateY(-10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }

        footer { background: #4a3f6b; color: #c4b5d4; padding: 30px 48px; text-align: center; font-size: 0.83rem; }
        /* Dark Mode */
        body.dark { background: #1a1625; color: #f0e6ff; }
        body.dark nav { background: linear-gradient(135deg, #2d2640 0%, #1e2a3a 100%); }
        body.dark .chat-wrap { background: #2d2640; border-color: #3d3456; }
        body.dark .chat-header { border-color: #3d3456; }
        body.dark .chat-partner-name { color: #f0e6ff; }
        body.dark .bubble.them { background: #3d3456; color: #f0e6ff; }
        body.dark .chat-input { border-color: #3d3456; }
        body.dark .chat-input textarea { background: #2d2640; border-color: #3d3456; color: #f0e6ff; }
        body.dark .reply-preview-bar { background: #2d2640; }
        body.dark .tabs { background: #2d2640; }
        body.dark .tab-btn { color: #c4b5d4; }
        body.dark .moti-form { background: #2d2640; border-color: #3d3456; }
        body.dark .moti-form textarea { background: #1a1625; border-color: #3d3456; color: #f0e6ff; }
        body.dark .moti-card { background: #2d2640; border-color: #3d3456; }
        body.dark .moti-body { color: #f0e6ff; }
        body.dark .emoji-picker { background: #2d2640; border-color: #3d3456; }
        body.dark footer { background: #0f0d1a; }
        .dark-toggle { background: none; border: 1.5px solid #fbcfe8; border-radius: 20px; padding: 7px 14px; font-size: 0.85rem; cursor: pointer; color: #e07aaa; font-family: 'Poppins', sans-serif; font-weight: 600; }
        body.dark .dark-toggle { border-color: #4a3f6b; color: #c4b5d4; }

        @media (max-width: 768px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.6rem; }
            .hero { padding: 36px 20px; }
            .hero h1 { font-size: 1.7rem; }
            .container { padding: 28px 16px 60px; }
            .moti-layout { grid-template-columns: 1fr; }
            .chat-body { max-height: 340px; }
            .bubble { max-width: 88%; }
            .emoji-picker { width: 260px; left: 0; }
            footer { padding: 24px 20px; }
        }
        @media (max-width: 480px) {
            .tab-btn { font-size: 0.78rem; padding: 9px 6px; }
            .btn-send-dm { padding: 11px 14px; font-size: 0.8rem; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">our<span>.keepsake</span></a>
    <div style="display:flex;gap:10px;align-items:center;">
        <button class="dark-toggle" onclick="toggleDark()" id="dark-btn">🌙</button>
        @if(auth()->user()->isAdmin())
        <a href="/admin" style="text-decoration:none;background:#fdf2f8;border:1.5px solid #fbcfe8;border-radius:20px;padding:8px 16px;font-size:0.85rem;font-weight:600;color:#e07aaa;">⚙️ Admin</a>
        @endif
        <a href="/profile" style="text-decoration:none;background:#fdf2f8;border:1.5px solid #fbcfe8;border-radius:20px;padding:8px 16px;font-size:0.85rem;font-weight:600;color:#e07aaa;">👤 Profil</a>
        <a href="/" class="back-btn">&#8592; Back</a>
    </div>
</nav>

@if(session('success'))
<div class="toast" id="toast">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="toast" id="toast" style="background:#e07aaa;">{{ session('error') }}</div>
@endif

<div class="hero">
    <h1>💌 Our Inbox</h1>
    <p>Just between us — chat & motivasi dari {{ auth()->user()->display_name ?: auth()->user()->name }} ke {{ $partner->display_name ?: $partner->name }}</p>
</div>

<div class="container">

    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('dm', this)">💬 Direct Message</button>
        <button class="tab-btn" onclick="switchTab('moti', this)">🌸 Motivasi</button>
    </div>

    {{-- TAB: DM --}}
    <div id="tab-dm" class="tab-panel active">
        <div class="chat-wrap">
            <div class="chat-header">
                @if($partner->avatar)
                    <img src="{{ Storage::url($partner->avatar) }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #fbcfe8;flex-shrink:0;">
                @else
                    <div class="chat-avatar">{{ strtoupper(substr($partner->name, 0, 1)) }}</div>
                @endif
                <div>
                    <div class="chat-partner-name">{{ $partner->display_name ?: $partner->name }}</div>
                    <div class="chat-partner-sub">Chat langsung 💬</div>
                </div>
            </div>

            @if($pinnedDms->count())
            <div class="pinned-dm-wrap">
                @foreach($pinnedDms as $p)
                <div class="pinned-dm-banner">
                    <span style="font-size:1rem;flex-shrink:0;">📌</span>
                    <div style="flex:1;min-width:0;">
                        <div class="pinned-dm-banner-label">Disematkan &middot; {{ $p->from->display_name ?: $p->from->name }}</div>
                        <div class="pinned-dm-banner-body" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $p->body }}</div>
                    </div>
                    <form action="/inbox/dm/{{ $p->id }}/pin" method="POST" style="flex-shrink:0;">
                        @csrf @method('PATCH')
                        <button type="submit" style="background:none;border:none;cursor:pointer;font-size:0.75rem;color:#d97706;font-family:'Poppins',sans-serif;">✕</button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif

            <div class="chat-body" id="chat-body">
                @forelse($dms as $dm)
                @php $isMe = $dm->from_user_id === auth()->id(); @endphp
                <div class="bubble-wrap {{ $isMe ? 'me' : 'them' }}" id="dm-{{ $dm->id }}">
                    <div class="bubble {{ $isMe ? 'me' : 'them' }}">
                        @if($dm->replyTo)
                        <div class="bubble-reply-preview">
                            ↩ {{ $dm->replyTo->from->name }}: {{ Str::limit($dm->replyTo->body, 50) }}
                        </div>
                        @endif
                        {{ $dm->body }}
                    </div>
                    <div class="bubble-meta">
                        <span>{{ $dm->created_at->format('H:i') }}</span>
                        <button class="btn-reply-dm" onclick="setReply({{ $dm->id }}, '{{ addslashes(Str::limit($dm->body, 50)) }}', '{{ addslashes($dm->from->name) }}')">↩ Balas</button>
                        <form action="/inbox/dm/{{ $dm->id }}/pin" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-pin-dm">{{ $dm->is_pinned ? '📌' : '📄' }}</button>
                        </form>
                        @if($isMe)
                        <form action="/inbox/dm/{{ $dm->id }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-del-dm">🗑</button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="empty-chat">Belum ada pesan. Mulai duluan! 💌</div>
                @endforelse
            </div>

            {{-- Reply preview bar --}}
            <div class="reply-preview-bar" id="reply-bar">
                <span id="reply-bar-text">Membalas...</span>
                <button onclick="clearReply()" style="background:none;border:none;color:#e07aaa;cursor:pointer;font-size:1rem;">✕</button>
            </div>

            <div class="chat-input" style="position:relative;">
                <div class="emoji-picker" id="emoji-picker">
                    <div class="emoji-section-label">Ekspresi</div>
                    <div class="emoji-grid">
                        @foreach(['😀','😁','😂','🤣','😃','😄','😅','😆','😇','😉','😊','🙂','🙃','😋','😌','😍','🥰','😘','😗','😙','😚','🤩','😏','😒','😞','😔','😟','😕','🙁','☹️','😣','😖','😫','😩','🥺','😢','😭','😤','😠','😡','🤬','😈','👿','😱','😨','😰','😥','😓','🤗','🤔','🤭','🤫','🤥','😶','😐','😑','😬','🙄','😯','😦','😧','😮','😲','🥱','😴','🤤','😪','😵','🤯','🥳','🥸','😎','🤓','🧐','😺','😸','😹','😻'] as $e)
                        <button type="button" onclick="insertEmoji('{{ $e }}')">{{ $e }}</button>
                        @endforeach
                    </div>
                    <div class="emoji-section-label">Love & Hati</div>
                    <div class="emoji-grid">
                        @foreach(['❤️','🧡','💛','💚','💙','💜','🖤','🤍','🤎','💕','💞','💓','💗','💖','💘','💝','💟','❣️','💔','❤️‍🔥','❤️‍🩹','😻','💏','👫','🫶','🥰','😍','😘'] as $e)
                        <button type="button" onclick="insertEmoji('{{ $e }}')">{{ $e }}</button>
                        @endforeach
                    </div>
                </div>
                <form action="/inbox/dm" method="POST" style="display:contents;">
                    @csrf
                    <input type="hidden" name="reply_to_id" id="reply_to_id" value="">
                    <button type="button" class="btn-emoji-toggle" onclick="toggleEmoji()" title="Emoji">😊</button>
                    <textarea name="body" id="dm-textarea" rows="1" placeholder="Tulis pesan..." required
                        oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
                    <button type="submit" class="btn-send-dm">Kirim ✈️</button>
                </form>
            </div>
        </div>
    </div>

    {{-- TAB: MOTIVASI --}}
    <div id="tab-moti" class="tab-panel">
        <div class="moti-layout">
            {{-- Kirim --}}
            <div>
                <div class="moti-col-title">✍️ Kirim ke {{ $partner->display_name ?: $partner->name }}</div>
                <div class="moti-form">
                    <form action="/inbox/motivasi" method="POST">
                        @csrf
                        <textarea name="body" rows="3" placeholder="Tulis motivasi, doa, atau kata-kata manis... 🌸" required></textarea>
                        <button type="submit" class="btn-send-moti">Kirim 🌸</button>
                    </form>
                </div>
                <div class="moti-col-title" style="margin-top:4px;">📤 Yang kamu kirim</div>
                @forelse($motivasiKirim as $m)
                <div class="moti-card">
                    <div class="moti-body">{{ $m->body }}</div>
                    @if($m->reaction)
                    <div style="font-size:1.3rem;margin:6px 0;" title="Reaksi dari {{ $partner->name }}">{{ $m->reaction }}</div>
                    @endif
                    <div class="moti-meta">
                        <span>{{ $m->created_at->diffForHumans() }}</span>
                        <form action="/inbox/motivasi/{{ $m->id }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-del-moti">🗑 Hapus</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="moti-empty">Belum pernah kirim motivasi 🌱</div>
                @endforelse
            </div>

            {{-- Terima --}}
            <div>
                <div class="moti-col-title">💛 Dari {{ $partner->display_name ?: $partner->name }} buat kamu</div>
                @forelse($motivasiTerima as $m)
                <div class="moti-card received">
                    <div style="font-size:1.3rem;margin-bottom:6px;">🌟</div>
                    <div class="moti-body">{{ $m->body }}</div>
                    @if($m->reaction)
                    <div style="font-size:1.4rem;margin:6px 0;">{{ $m->reaction }}</div>
                    @endif
                    <div class="react-bar">
                        @foreach(['❤️','🥹','😍','🤩','💪','🙏','😭','✨'] as $emoji)
                        <form action="/inbox/motivasi/{{ $m->id }}/react" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="reaction" value="{{ $emoji }}">
                            <button type="submit" class="react-btn {{ $m->reaction === $emoji ? 'picked' : '' }}">{{ $emoji }}</button>
                        </form>
                        @endforeach
                    </div>
                    <div class="moti-meta" style="margin-top:8px;">
                        <span>{{ $m->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="moti-empty">Belum ada motivasi masuk 🌸</div>
                @endforelse
            </div>
        </div>
    </div>

</div>

<footer style="background:#2d2640;color:#a89fc0;padding:30px 48px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;font-size:0.85rem;"><div style="font-family:'Playfair Display',serif;font-style:italic;color:#f9a8d4;font-size:1.3rem;">our<span style="color:#93c5fd;">.keepsake</span></div><div style="display:flex;gap:24px;"><a href="https://www.instagram.com/adventuraven" style="color:#a89fc0;text-decoration:none;">@adventuraven</a><a href="https://www.instagram.com/chezzyv._" style="color:#a89fc0;text-decoration:none;">@chezzyv._</a></div><p>&copy; 2026 Our Keepsake. LOVE Y'ALL.</p></footer>

<script>
    // Scroll chat ke bawah
    var chatBody = document.getElementById('chat-body');
    if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;

    // Preserve scroll
    var savedScroll = sessionStorage.getItem('inbox_scroll');
    if (savedScroll) { window.scrollTo(0, parseInt(savedScroll)); sessionStorage.removeItem('inbox_scroll'); }
    document.querySelectorAll('form').forEach(function(f) {
        f.addEventListener('submit', function() { sessionStorage.setItem('inbox_scroll', window.scrollY); });
    });

    function switchTab(tab, btn) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        btn.classList.add('active');
        if (tab === 'moti') btn.classList.add('blue');
    }

    var replyId = null;
    function setReply(id, body, name) {
        replyId = id;
        document.getElementById('reply_to_id').value = id;
        document.getElementById('reply-bar-text').textContent = '↩ Membalas ' + name + ': ' + body;
        document.getElementById('reply-bar').classList.add('show');
        document.getElementById('dm-textarea').focus();
    }
    function clearReply() {
        replyId = null;
        document.getElementById('reply_to_id').value = '';
        document.getElementById('reply-bar').classList.remove('show');
    }

    function toggleEmoji() {
        document.getElementById('emoji-picker').classList.toggle('open');
    }
    function insertEmoji(e) {
        var ta = document.getElementById('dm-textarea');
        var pos = ta.selectionStart;
        ta.value = ta.value.slice(0, pos) + e + ta.value.slice(pos);
        ta.selectionStart = ta.selectionEnd = pos + e.length;
        ta.focus();
        ta.dispatchEvent(new Event('input'));
    }
    document.addEventListener('click', function(ev) {
        var picker = document.getElementById('emoji-picker');
        if (!picker) return;
        if (!picker.contains(ev.target) && !ev.target.classList.contains('btn-emoji-toggle')) {
            picker.classList.remove('open');
        }
    });

    var toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => toast.classList.remove('show'), 3100);
    }

    function toggleDark() {
        document.body.classList.toggle('dark');
        localStorage.setItem('dark', document.body.classList.contains('dark') ? '1' : '0');
        document.getElementById('dark-btn').textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
    }
    if (localStorage.getItem('dark') === '1') {
        document.body.classList.add('dark');
        document.getElementById('dark-btn').textContent = '☀️';
    }
</script>

</body>
</html>
