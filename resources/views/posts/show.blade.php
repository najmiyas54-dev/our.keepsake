<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} &mdash; Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #fdf2f8; color: #4a3f6b; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
        .container { animation: fadeUp 0.7s cubic-bezier(.22,1,.36,1) both; }
        nav { background: #fff; padding: 18px 60px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 12px rgba(224,122,170,0.12); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 1.8rem; font-weight: 700; color: #e07aaa; }
        .logo span { color: #93c5fd; }
        nav ul { list-style: none; display: flex; gap: 32px; align-items: center; }
        nav ul a { text-decoration: none; color: #9b8bb0; font-weight: 500; font-size: 0.95rem; transition: color 0.2s; }
        nav ul a:hover { color: #e07aaa; }
        .nav-btn { background: #fbcfe8; color: #be185d !important; padding: 8px 22px; border-radius: 20px; font-weight: 600 !important; }
        .container { max-width: 780px; margin: 60px auto; padding: 0 24px 80px; }
        @media (max-width: 768px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.4rem; }
            .container { margin: 32px auto; padding: 0 16px 60px; }
            .post-title { font-size: 1.5rem; }
            .admin-bar { flex-wrap: wrap; gap: 8px; }
        }
        .post-tag { display: inline-block; background: #fdf2f8; color: #e07aaa; padding: 5px 14px; border-radius: 12px; font-size: 0.78rem; font-weight: 600; margin-bottom: 16px; }
        .post-title { font-size: 2rem; font-weight: 700; color: #4a3f6b; line-height: 1.3; margin-bottom: 10px; }
        .post-meta { font-size: 0.82rem; color: #c4b5d4; margin-bottom: 28px; }
        .post-img { display: block; max-width: 360px; max-height: 480px; width: auto; height: auto; object-fit: contain; border-radius: 20px; margin: 0 auto 32px; }
        .post-desc { font-size: 1rem; color: #7c6f9a; line-height: 1.9; }
        .divider { border: none; border-top: 1.5px solid #fbcfe8; margin: 40px 0; }
        .edit-input { width:100%; padding:9px 13px; border-radius:10px; border:1.5px solid #fbcfe8; font-family:'Poppins',sans-serif; font-size:0.85rem; outline:none; margin-bottom:10px; display:block; background:#fff; }
        .edit-input:focus { border-color:#e07aaa; }
        .btn-pink { background:#e07aaa; color:#fff; padding:9px 22px; border-radius:12px; border:none; font-family:'Poppins',sans-serif; font-weight:600; font-size:0.85rem; cursor:pointer; }
        .btn-gray { background:#f3f0f8; color:#9b8bb0; padding:9px 22px; border-radius:12px; border:none; font-family:'Poppins',sans-serif; font-weight:600; font-size:0.85rem; cursor:pointer; }
        .btn-red { background:#fee2e2; color:#b91c1c; padding:9px 22px; border-radius:12px; border:none; font-family:'Poppins',sans-serif; font-weight:600; font-size:0.85rem; cursor:pointer; }
        .post-content { font-size: 1rem; color: #7c6f9a; line-height: 2; }
        .admin-bar { display:flex; gap:12px; margin-bottom:32px; align-items:center; }
        /* Modal */
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(74,63,107,0.45); z-index:200; align-items:center; justify-content:center; }
        .modal-overlay.active { display:flex; }
        .modal-box { background:#fff; border-radius:20px; padding:36px 32px; max-width:380px; width:90%; text-align:center; box-shadow:0 8px 40px rgba(224,122,170,0.18); }
        .modal-box h3 { font-size:1.1rem; font-weight:700; color:#4a3f6b; margin-bottom:10px; }
        .modal-box p { font-size:0.88rem; color:#9b8bb0; margin-bottom:24px; }
        .modal-actions { display:flex; gap:12px; justify-content:center; }
    </style>
</head>
<body>

<nav>
    <div class="logo">our<span>.keepsake</span></div>
    <ul>
        <li><a href="/">&larr; Kembali</a></li>
        @auth
            <li style="color:#9b8bb0;font-size:0.9rem;font-weight:500;">Hi, {{ auth()->user()->name }} &#128075;</li>
            <li>
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-btn" style="border:none;cursor:pointer;">Keluar</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>

<div class="container">

    @if(session('success'))
    <div id="toast" style="position:fixed;top:24px;right:24px;z-index:999;background:#fff;border-left:4px solid #e07aaa;border-radius:14px;padding:14px 22px;box-shadow:0 8px 32px rgba(224,122,170,0.18);font-size:0.88rem;font-weight:500;color:#4a3f6b;min-width:220px;animation:slideIn 0.3s ease;">
        ✓ {{ session('success') }}
    </div>
    <style>@keyframes slideIn{from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:translateX(0)}}</style>
    <script>setTimeout(()=>{var t=document.getElementById('toast');if(t)t.style.display='none';},3000);</script>
    @endif

    @php
        $mainSrc = $post->content_image ? asset('storage/'.$post->content_image) : null;
        $canDeleteMain = (bool) $post->content_image;
        $totalPhotos = ($mainSrc ? 1 : 0) + $post->images->count();
    @endphp

    @auth
    <div class="admin-bar">
        <button onclick="toggleEdit()" id="btn-edit" class="btn-pink">&#9998; Edit Cerita</button>
        @if($totalPhotos < 3)
        <button onclick="toggleTambahFoto()" id="btn-tambah-foto" class="btn-pink" style="background:#a78bfa;">&#43; Tambah Foto</button>
        @endif
        <button onclick="document.getElementById('modal-hapus').classList.add('active')" class="btn-red">&#128465; Hapus Post</button>
    </div>

    {{-- Form tambah foto ngambang --}}
    <div id="tambah-foto-mode" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:300;background:#fff;border-radius:20px;padding:28px 32px;box-shadow:0 12px 48px rgba(74,63,107,0.18);min-width:300px;">
        <p style="font-weight:600;color:#4a3f6b;margin-bottom:14px;">Tambah Foto</p>
        <form action="/posts/{{ $post->id }}/images" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled=true;">
            @csrf
            <input type="file" name="image" accept="image/*" required style="font-size:0.85rem;margin-bottom:14px;display:block;">
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn-pink" style="background:#a78bfa;">Upload</button>
                <button type="button" onclick="toggleTambahFoto()" class="btn-gray">Batal</button>
            </div>
        </form>
    </div>
    <div id="overlay-tambah" onclick="toggleTambahFoto()" style="display:none;position:fixed;inset:0;background:rgba(74,63,107,0.3);z-index:299;"></div>

    {{-- Form edit cerita ngambang --}}
    <div id="edit-mode" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:300;background:#fff;border-radius:20px;padding:28px 32px;box-shadow:0 12px 48px rgba(74,63,107,0.18);width:90%;max-width:560px;">
        <p style="font-weight:600;color:#4a3f6b;margin-bottom:14px;">Edit Cerita</p>
        <form action="/posts/{{ $post->id }}" method="POST">
            @csrf
            <textarea name="content" rows="10" placeholder="Tulis cerita di sini..." class="edit-input" style="resize:vertical;">{{ $post->content }}</textarea>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn-pink">Simpan</button>
                <button type="button" onclick="toggleEdit()" class="btn-gray">Batal</button>
            </div>
        </form>
    </div>
    <div id="overlay-edit" onclick="toggleEdit()" style="display:none;position:fixed;inset:0;background:rgba(74,63,107,0.3);z-index:299;"></div>

    {{-- Form ganti foto ngambang (dipanggil per foto) --}}
    <div id="ganti-foto-mode" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:300;background:#fff;border-radius:20px;padding:28px 32px;box-shadow:0 12px 48px rgba(74,63,107,0.18);min-width:300px;">
        <p style="font-weight:600;color:#4a3f6b;margin-bottom:14px;">Ganti Foto</p>
        <form action="/posts/{{ $post->id }}/content-image" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="content_image" accept="image/*" required style="font-size:0.85rem;margin-bottom:14px;display:block;">
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn-pink" style="background:#93c5fd;">Simpan</button>
                <button type="button" onclick="toggleGantiFoto()" class="btn-gray">Batal</button>
            </div>
        </form>
    </div>
    <div id="overlay-ganti" onclick="toggleGantiFoto()" style="display:none;position:fixed;inset:0;background:rgba(74,63,107,0.3);z-index:299;"></div>
    @endauth

    {{-- View mode --}}
    <div id="view-mode">
        <span class="post-tag">{{ $post->tag }}</span>
        <h1 class="post-title">{{ $post->title }}</h1>
        <p class="post-meta">{{ $post->meta }}</p>
        @if($totalPhotos > 0)
        @if($totalPhotos === 1)
        <div style="display:flex;justify-content:center;margin-bottom:36px;">
            @if($mainSrc)
            <div style="position:relative;display:inline-block;">
                <img src="{{ $mainSrc }}" onclick="openLightbox('{{ $mainSrc }}')" style="max-width:480px;width:100%;height:auto;border-radius:24px;box-shadow:0 8px 32px rgba(224,122,170,0.18);display:block;cursor:zoom-in;">
                @auth
                <div style="position:absolute;top:10px;right:10px;display:flex;gap:6px;">
                    <form action="/posts/{{ $post->id }}/content-image" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="event.stopPropagation();return confirm('Hapus foto ini?')" style="background:rgba(255,255,255,0.88);color:#b91c1c;border:none;border-radius:50%;width:32px;height:32px;font-size:0.8rem;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.12);">&#128465;</button>
                    </form>
                    <button onclick="event.stopPropagation();toggleGantiFoto()" style="background:rgba(255,255,255,0.88);color:#4a3f6b;border:none;border-radius:50%;width:32px;height:32px;font-size:0.8rem;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.12);">&#9998;</button>
                </div>
                @endauth
            </div>
            @elseif($post->images->count() === 1)
            @php $img = $post->images->first(); @endphp
            <div style="position:relative;display:inline-block;">
                <img src="{{ asset('storage/'.$img->image) }}" onclick="openLightbox('{{ asset('storage/'.$img->image) }}')" style="max-width:480px;width:100%;height:auto;border-radius:24px;box-shadow:0 8px 32px rgba(224,122,170,0.18);display:block;cursor:zoom-in;">
                @auth
                <form action="/post-images/{{ $img->id }}" method="POST" style="position:absolute;top:10px;right:10px;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="event.stopPropagation();return confirm('Hapus foto ini?')" style="background:rgba(255,255,255,0.88);color:#b91c1c;border:none;border-radius:50%;width:32px;height:32px;font-size:0.8rem;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.12);">&#128465;</button>
                </form>
                @endauth
            </div>
            @endif
        </div>
        @else
        <div style="display:grid;grid-template-columns:repeat({{ min($totalPhotos,3) }}, 1fr);gap:14px;margin-bottom:36px;">
            @if($mainSrc)
            <div style="position:relative;">
                <img src="{{ $mainSrc }}" onclick="openLightbox('{{ $mainSrc }}')" style="width:100%;height:360px;object-fit:cover;border-radius:20px;box-shadow:0 6px 24px rgba(224,122,170,0.15);display:block;cursor:zoom-in;">
                @auth
                <div style="position:absolute;top:8px;right:8px;display:flex;gap:6px;">
                    <form action="/posts/{{ $post->id }}/content-image" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus foto ini?')" style="background:rgba(255,255,255,0.88);color:#b91c1c;border:none;border-radius:50%;width:32px;height:32px;font-size:0.8rem;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.12);">&#128465;</button>
                    </form>
                    <button onclick="toggleGantiFoto()" style="background:rgba(255,255,255,0.88);color:#4a3f6b;border:none;border-radius:50%;width:32px;height:32px;font-size:0.8rem;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.12);">&#9998;</button>
                </div>
                @endauth
            </div>
            @endif
            @foreach($post->images as $img)
            <div style="position:relative;">
                <img src="{{ asset('storage/'.$img->image) }}" onclick="openLightbox('{{ asset('storage/'.$img->image) }}')" style="width:100%;height:360px;object-fit:cover;border-radius:20px;box-shadow:0 6px 24px rgba(224,122,170,0.15);display:block;cursor:zoom-in;">
                @auth
                <form action="/post-images/{{ $img->id }}" method="POST" style="position:absolute;top:8px;right:8px;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus foto ini?')" style="background:rgba(255,255,255,0.88);color:#b91c1c;border:none;border-radius:50%;width:32px;height:32px;font-size:0.8rem;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.12);">&#128465;</button>
                </form>
                @endauth
            </div>
            @endforeach
        </div>
        @endif
        @endif

        <p class="post-desc">{{ $post->description }}</p>
        @if($post->content)
            <hr class="divider">
            <div class="post-content">{!! nl2br(e($post->content)) !!}</div>
        @endif
    </div>



</div>

{{-- Modal Hapus --}}
@auth
<div class="modal-overlay" id="modal-hapus">
    <div class="modal-box">
        <h3>Hapus Post?</h3>
        <p>Post "<strong>{{ $post->title }}</strong>" akan dihapus permanen. Yakin?</p>
        <div class="modal-actions">
            <form action="/posts/{{ $post->id }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="btn-red">Ya, Hapus</button>
            </form>
            <button onclick="document.getElementById('modal-hapus').classList.remove('active')" class="btn-gray">Batal</button>
        </div>
    </div>
</div>
@endauth

<script>
    function toggleEdit() {
        var el = document.getElementById('edit-mode');
        var ov = document.getElementById('overlay-edit');
        var show = el.style.display === 'none';
        el.style.display = show ? 'block' : 'none';
        ov.style.display = show ? 'block' : 'none';
    }
    function toggleTambahFoto() {
        var el = document.getElementById('tambah-foto-mode');
        var ov = document.getElementById('overlay-tambah');
        var show = el.style.display === 'none';
        el.style.display = show ? 'block' : 'none';
        ov.style.display = show ? 'block' : 'none';
    }
    function toggleGantiFoto() {
        var el = document.getElementById('ganti-foto-mode');
        var ov = document.getElementById('overlay-ganti');
        var show = el.style.display === 'none';
        el.style.display = show ? 'block' : 'none';
        ov.style.display = show ? 'block' : 'none';
    }
</script>

{{-- Lightbox --}}
<div id="lightbox" onclick="closeLightbox()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:500;align-items:center;justify-content:center;cursor:zoom-out;">
    <img id="lightbox-img" src="" style="max-width:92vw;max-height:92vh;border-radius:16px;box-shadow:0 8px 48px rgba(0,0,0,0.5);object-fit:contain;">
    <button onclick="closeLightbox()" style="position:fixed;top:20px;right:24px;background:rgba(255,255,255,0.15);color:#fff;border:none;border-radius:50%;width:40px;height:40px;font-size:1.2rem;cursor:pointer;">&#10005;</button>
</div>

<script>
    function openLightbox(src) {
        var lb = document.getElementById('lightbox');
        document.getElementById('lightbox-img').src = src;
        lb.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeLightbox(); });
</script>

</body>
</html>
