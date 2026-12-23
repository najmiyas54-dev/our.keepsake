<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Box — Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; padding: 40px 60px; }
        h1 { font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; }
        p.sub { color: #9b8bb0; font-size: 0.9rem; margin-bottom: 32px; }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(224,122,170,0.08);
        }
        .sender { font-size: 0.8rem; color: #c4b5d4; margin-bottom: 8px; }
        .message-text { font-size: 0.95rem; color: #4a3f6b; margin-bottom: 16px; }
        .reply-box {
            background: #eff6ff;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 0.88rem;
            color: #3b82f6;
            margin-bottom: 16px;
        }
        textarea {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #fbcfe8;
            font-family: 'Poppins', sans-serif;
            font-size: 0.88rem;
            resize: none;
            outline: none;
            margin-bottom: 10px;
        }
        button {
            background: #e07aaa;
            color: #fff;
            padding: 9px 24px;
            border-radius: 20px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
        }
        button:hover { background: #c4527e; }
        .btn-ig {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            margin-left: 8px;
        }
        .btn-ig:hover { opacity: 0.85; }
        .alert { background: #d1fae5; color: #065f46; padding: 12px 18px; border-radius: 10px; margin-bottom: 24px; font-size: 0.88rem; }
        .back { display: inline-block; margin-bottom: 24px; color: #e07aaa; text-decoration: none; font-size: 0.88rem; font-weight: 600; }
    </style>
</head>
<body>
    <a href="/" class="back">← Kembali</a>
    <h1>💌 Message Box</h1>
    <p class="sub">Pesan yang masuk dari pengunjung.</p>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @forelse($messages as $msg)
        <div class="card">
            <div class="sender">Dari: {{ $msg->sender_name }} · {{ $msg->created_at->diffForHumans() }}</div>
            <div class="message-text">{{ $msg->content }}</div>

            @if($msg->reply)
                <div class="reply-box">💬 Balasan: {{ $msg->reply }}</div>
            @endif

            <form action="/messages/{{ $msg->id }}/reply" method="POST">
                @csrf
                @method('PATCH')
                <textarea name="reply" rows="2" placeholder="Tulis balasan...">{{ $msg->reply }}</textarea>
                <button type="submit">Kirim Balasan</button>
                <button type="button" class="btn-ig" onclick="downloadStory(this)"
                    data-sender="{{ $msg->sender_name }}"
                    data-content="{{ $msg->content }}"
                    data-reply="{{ $msg->reply }}">📸 Download Story</button>
            </form>
        </div>
    @empty
        <p style="color:#9b8bb0;">Belum ada pesan masuk.</p>
    @endforelse
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<div id="story-template" style="position:fixed;top:-9999px;left:-9999px;width:1080px;height:1920px;background:linear-gradient(160deg,#fdf2f8 0%,#fce7f3 50%,#ede9fe 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:120px 100px;font-family:'Poppins',sans-serif;">
    <div style="font-size:80px;margin-bottom:32px;">💌</div>
    <div id="s-sender" style="font-size:36px;color:#c4b5d4;margin-bottom:40px;"></div>
    <div id="s-msg" style="font-size:52px;color:#4a3f6b;text-align:center;line-height:1.6;margin-bottom:48px;font-weight:600;"></div>
    <div id="s-reply" style="display:none;background:#eff6ff;border-radius:24px;padding:32px 48px;font-size:40px;color:#3b82f6;text-align:center;line-height:1.5;"></div>
    <div style="position:absolute;bottom:100px;font-size:32px;color:#c4b5d4;font-weight:600;">✨ Our Keepsake</div>
</div>
<script>
function downloadStory(btn) {
    const sender = btn.dataset.sender;
    const content = btn.dataset.content;
    const reply = btn.dataset.reply;
    document.getElementById('s-sender').textContent = 'Dari: ' + sender;
    document.getElementById('s-msg').textContent = content;
    const replyEl = document.getElementById('s-reply');
    if (reply) {
        replyEl.style.display = 'block';
        replyEl.textContent = '💬 ' + reply;
    } else {
        replyEl.style.display = 'none';
    }
    const el = document.getElementById('story-template');
    el.style.top = '-9999px';
    el.style.left = '-9999px';
    html2canvas(el, { width: 1080, height: 1920, scale: 1 }).then(canvas => {
        const a = document.createElement('a');
        a.download = 'chessy-story.png';
        a.href = canvas.toDataURL('image/png');
        a.click();
    });
}
</script>
</body>
</html>
