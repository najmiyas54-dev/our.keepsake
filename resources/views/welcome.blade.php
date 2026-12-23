<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #fdf2f8; color: #4a3f6b; }

        /* Animations */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(36px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes floatIn { from { opacity: 0; transform: translateY(40px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
        .hero-text { animation: fadeUp 0.7s cubic-bezier(.22,1,.36,1) both; }
        .reveal { opacity: 0; transform: translateY(40px); transition: opacity 0.65s ease, transform 0.65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; }
        .logo span { color: #93c5fd; }
        nav ul { list-style: none; display: flex; gap: 28px; align-items: center; margin-right: 24px; }
        nav ul a { text-decoration: none; color: #9b8bb0; font-weight: 500; font-size: 0.95rem; transition: color 0.2s; }
        nav ul a:hover { color: #e07aaa; }
        .nav-btn { background: #fbcfe8; color: #be185d !important; padding: 9px 24px; border-radius: 20px; font-weight: 600 !important; font-size: 0.9rem; }
        .nav-btn:hover { background: #f9a8d4 !important; color: #fff !important; }
        .hide-mobile { display: list-item; }
        .hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 4px; background: none; border: none; }
        .hamburger span { display: block; width: 24px; height: 2px; background: #e07aaa; border-radius: 2px; transition: all 0.3s; }
        .mobile-menu { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(253,242,248,0.98); z-index: 200; flex-direction: column; align-items: center; justify-content: center; gap: 28px; }
        .mobile-menu.open { display: flex; }
        .mobile-menu a, .mobile-menu button { font-family: 'Poppins', sans-serif; font-size: 1.2rem; font-weight: 600; color: #4a3f6b; text-decoration: none; background: none; border: none; cursor: pointer; }
        .mobile-menu .close-btn { position: absolute; top: 24px; right: 24px; font-size: 1.8rem; color: #e07aaa; background: none; border: none; cursor: pointer; line-height: 1; }
        .mobile-menu .nav-btn-mobile { background: #fbcfe8; color: #be185d; padding: 10px 28px; border-radius: 20px; font-size: 1rem; }
        @media (max-width: 768px) { .hide-mobile { display: none; } .hamburger { display: flex; } nav ul { display: none; } }

        .hero { display: flex; align-items: center; justify-content: space-between; padding: 80px 48px; background: linear-gradient(135deg, #fdf2f8 0%, #eff6ff 100%); min-height: 88vh; }
        .hero-text { max-width: 520px; }
        .hero-badge { display: inline-block; background: #fbcfe8; color: #be185d; padding: 6px 18px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; margin-bottom: 20px; letter-spacing: 1px; }
        .hero-text h1 { font-size: 3rem; font-weight: 700; color: #4a3f6b; line-height: 1.2; margin-bottom: 18px; }
        .hero-text h1 span { color: #e07aaa; }
        .hero-text p { font-size: 1.05rem; color: #7c6f9a; line-height: 1.8; margin-bottom: 32px; }
        .hero-buttons { display: flex; gap: 16px; flex-wrap: wrap; }
        @media (max-width: 768px) { .btn-msg { flex-basis: 100%; text-align: center; } }
        .btn-primary { background: #e07aaa; color: #fff; padding: 13px 32px; border-radius: 25px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: background 0.2s, transform 0.2s; box-shadow: 0 4px 15px rgba(224,122,170,0.35); }
        .btn-primary:hover { background: #c4527e; transform: translateY(-2px); }
        .btn-secondary { background: #fff; color: #60a5fa; padding: 13px 32px; border-radius: 25px; text-decoration: none; font-weight: 600; font-size: 0.95rem; border: 2px solid #bfdbfe; transition: all 0.2s; }
        .btn-secondary:hover { border-color: #60a5fa; transform: translateY(-2px); }

        /* Hero image tilt */
        .hero-image-wrap { width: 320px; height: 420px; flex-shrink: 0; border-radius: 40px; overflow: hidden; box-shadow: 0 20px 60px rgba(224,122,170,0.2); animation: floatIn 0.9s cubic-bezier(.22,1,.36,1) both; transition: transform 0.1s ease, box-shadow 0.1s ease; will-change: transform; cursor: pointer; }
        .hero-image-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .stats { display: flex; justify-content: center; gap: 40px; padding: 40px 48px; background: #fff; box-shadow: 0 2px 12px rgba(224,122,170,0.08); flex-wrap: wrap; }
        .stat-item { text-align: center; }
        .stat-item h3 { font-size: 2rem; font-weight: 700; color: #e07aaa; }
        .stat-item p { font-size: 0.85rem; color: #9b8bb0; font-weight: 500; }
        .section { padding: 70px 48px; }
        .section-header { text-align: center; margin-bottom: 48px; }
        .section-header h2 { font-size: 2rem; font-weight: 700; color: #4a3f6b; margin-bottom: 10px; }
        .section-header p { color: #9b8bb0; font-size: 0.95rem; }
        .posts-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .post-card { background: white; border-radius: 16px; overflow: hidden; transition: transform 0.2s; }
        .post-card:hover { transform: translateY(-6px); }
        .post-thumb { height: 180px; display: flex; align-items: center; justify-content: center; font-size: 3.5rem; }
        .thumb-2 { background: linear-gradient(135deg, #bfdbfe, #eff6ff); }
        .post-thumb-img { width: 100%; height: 520px; object-fit: cover; object-position: center 15%; display: block; }
        .post-body { padding: 12px 14px; background: white; }
        .post-tag { display: inline-block; background: #fdf2f8; color: #e07aaa; padding: 4px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-bottom: 10px; }
        .post-body h3 { font-size: 1.05rem; font-weight: 600; color: #4a3f6b; margin-bottom: 8px; line-height: 1.4; }
        .post-body p { font-size: 0.85rem; color: #9b8bb0; line-height: 1.6; margin-bottom: 16px; }
        .post-meta { display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; color: #c4b5d4; }
        .categories { background: #eff6ff; }
        .categories-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .categories-grid.center-2 { grid-template-columns: repeat(3, 380px); justify-content: center; }
        @media (max-width: 1300px) { .categories-grid.center-2 { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { .categories-grid.center-2 { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 480px) { .categories-grid.center-2 { grid-template-columns: 1fr; } }
        .category-card { background: #fff; border-radius: 24px; padding: 60px 40px; text-align: center; box-shadow: 0 4px 15px rgba(147,197,253,0.15); transition: transform 0.2s; cursor: pointer; min-height: 260px; }
        .category-card:hover { transform: translateY(-4px); }
        .category-icon { font-size: 2.5rem; margin-bottom: 12px; }
        .category-card h4 { font-size: 0.95rem; font-weight: 600; color: #4a3f6b; margin-bottom: 4px; }
        .category-card p { font-size: 0.8rem; color: #9b8bb0; }
        .newsletter { background: linear-gradient(135deg, #e07aaa, #93c5fd); padding: 70px 48px; text-align: center; color: #fff; }
        .newsletter h2 { font-size: 2rem; font-weight: 700; margin-bottom: 12px; }
        .newsletter p { font-size: 1rem; opacity: 0.9; margin-bottom: 32px; }
        footer { background: #2d2640; color: #a89fc0; padding: 40px 48px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
        footer .logo { font-family: 'Playfair Display', serif; font-style: italic; color: #f9a8d4; font-size: 1.3rem; }
        footer .logo span { color: #93c5fd; }
        footer p { font-size: 0.85rem; }
        footer .footer-links { display: flex; gap: 24px; }
        footer .footer-links a { color: #a89fc0; text-decoration: none; font-size: 0.85rem; transition: color 0.2s; }
        footer .footer-links a:hover { color: #f9a8d4; }
        .edit-input { width:100%;padding:8px 12px;border-radius:10px;border:1.5px solid #fbcfe8;font-family:'Poppins',sans-serif;font-size:0.82rem;outline:none;margin-bottom:8px;display:block; }
        .edit-btn { background:#e07aaa;color:#fff;padding:7px 18px;border-radius:12px;border:none;font-family:'Poppins',sans-serif;font-weight:600;font-size:0.82rem;cursor:pointer; }
        .btn-blue { background:#eff6ff;color:#3b82f6;padding:6px 14px;border-radius:12px;border:none;font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;cursor:pointer; }
        .btn-red { background:#fee2e2;color:#b91c1c;padding:6px 14px;border-radius:12px;border:none;font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;cursor:pointer; }

        @media (max-width: 1024px) { nav { padding: 18px 32px; } .hero { padding: 60px 32px; } .stats { padding: 36px 32px; gap: 28px; } .section { padding: 60px 32px; } .newsletter { padding: 60px 32px; } footer { padding: 32px 32px; } }
        @media (max-width: 768px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.5rem; }
            .hero { flex-direction: column; text-align: center; padding: 40px 20px; min-height: unset; gap: 28px; }
            .hero-text { max-width: 100%; }
            .hero-text h1 { font-size: 2rem; }
            .hero-text p { font-size: 0.95rem; }
            .hero-image-wrap { width: 240px; height: 300px; }
            .hero-buttons { justify-content: center; flex-wrap: wrap; gap: 10px; }
            .btn-primary, .btn-secondary { padding: 11px 22px; font-size: 0.88rem; }
            .stats { padding: 24px 20px; gap: 16px; }
            .stat-item h3 { font-size: 1.5rem; }
            .section { padding: 40px 20px; }
            .section-header h2 { font-size: 1.5rem; }
            .posts-grid { grid-template-columns: 1fr; gap: 20px; }
            .post-thumb-img { height: 260px; }
            .newsletter { padding: 48px 20px; }
            .newsletter h2 { font-size: 1.5rem; }
            footer { padding: 24px 20px; flex-direction: column; text-align: center; gap: 12px; }
            .footer-links { justify-content: center; }
            .category-card { padding: 32px 20px; min-height: unset; }
            #add-card-form .edit-input-grid { grid-template-columns: 1fr !important; }
        }
        @media (max-width: 480px) {
            .hero-text h1 { font-size: 1.5rem; }
            .hero-image-wrap { width: 180px; height: 230px; }
        }

        /* Dark Mode */
        body.dark { background-color: #1a1625; color: #f0e6ff; }
        body.dark nav { background: linear-gradient(135deg, #2d2640 0%, #1e2a3a 100%); }
        body.dark nav ul a { color: #c4b5d4; }
        body.dark .stats { background: #2d2640; }
        body.dark .stat-item p { color: #c4b5d4; }
        body.dark .section { background: #1a1625; }
        body.dark .categories { background: #1e1b2e; }
        body.dark .post-card { background: #2d2640; }
        body.dark .post-body { background: #2d2640; }
        body.dark .post-body h3 { color: #f0e6ff; }
        body.dark .post-body p { color: #c4b5d4; }
        body.dark .post-tag { background: #3d3456; color: #f9a8d4; }
        body.dark .category-card { background: #2d2640; }
        body.dark .category-card h4 { color: #f0e6ff; }
        body.dark .category-card p { color: #c4b5d4; }
        body.dark .section-header h2 { color: #f0e6ff; }
        body.dark .section-header p { color: #c4b5d4; }
        body.dark footer { background: #0f0d1a; }
        body.dark .hero { background: linear-gradient(135deg, #1a1625 0%, #1e2a3a 100%); }
        body.dark .hero-text h1 { color: #f0e6ff; }
        body.dark .hero-text p { color: #c4b5d4; }
        body.dark .btn-secondary { background: #2d2640; color: #93c5fd; border-color: #3d4f6b; }
        body.dark .mobile-menu { background: rgba(26,22,37,0.98); }
        body.dark .mobile-menu a { color: #f0e6ff; }
        .dark-toggle { background: none; border: 1.5px solid #fbcfe8; border-radius: 20px; padding: 7px 14px; font-size: 0.85rem; cursor: pointer; color: #e07aaa; font-family: 'Poppins', sans-serif; font-weight: 600; transition: all 0.2s; }
        body.dark .dark-toggle { border-color: #4a3f6b; color: #c4b5d4; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">Ours<span>.Keepsake</span></div>
        <ul>
            <li><a href="#">Home</a></li>

            @auth
                <li class="hide-mobile" style="color:#9b8bb0;font-size:0.9rem;font-weight:500;">Hi, {{ auth()->user()->name }} &#128075;</li>
                <li>
                    <a href="/inbox" style="position:relative;text-decoration:none;background:#fdf2f8;border:1.5px solid #fbcfe8;border-radius:20px;padding:8px 16px;font-size:0.85rem;font-weight:600;color:#e07aaa;display:inline-flex;align-items:center;gap:6px;">
                        &#128140; Inbox
                        <span id="notif-badge" style="display:none;background:#e07aaa;color:#fff;border-radius:50%;width:18px;height:18px;font-size:0.65rem;font-weight:700;align-items:center;justify-content:center;">0</span>
                    </a>
                </li>
                <li>
                    <form action="/logout" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-btn" style="border:none;cursor:pointer;">Keluar</button>
                    </form>
                </li>
            @else
                <li><a href="/login" class="nav-btn">Masuk</a></li>
            @endauth
        </ul>
        <button class="dark-toggle" onclick="toggleDark()" id="dark-btn">🌙</button>
        <button class="hamburger" onclick="openMobileMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <button class="close-btn" onclick="closeMobileMenu()">&#10005;</button>
        <a href="#" onclick="closeMobileMenu()">Home</a>
        <a href="#lore" onclick="closeMobileMenu()">About</a>
        <a href="#record" onclick="closeMobileMenu()">Records</a>
        <a href="/pesan" onclick="closeMobileMenu()">Message</a>
        @auth
            <span style="color:#9b8bb0;font-size:1rem;font-weight:500;">Hi, {{ auth()->user()->name }} &#128075;</span>
            <a href="/inbox" onclick="closeMobileMenu()" style="color:#e07aaa;">&#128140; Inbox</a>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="nav-btn-mobile">Keluar</button>
            </form>
        @else
            <a href="/login" class="nav-btn-mobile">Masuk</a>
        @endauth
    </div>

    <section class="hero">
        <div class="hero-text">
            <span class="hero-badge">&#10024; Welcome to Our Blog</span>
            <h1>Chessy <span style="color:#e07aaa;">Laurent</span> &<span style="color:#93c5fd;"> Raden </span> Adyaksa</h1>
            <p>It's all about him, me, and the little things that make us who we are. Anyway, welcome to our little space!</p>
            <div class="hero-buttons">
                <a href="#lore" class="btn-primary">About us</a>
                <a href="#record" class="btn-secondary">Records</a>
                <a href="/pesan" class="btn-secondary btn-msg">Message</a>
            </div>
        </div>
        <div class="hero-image-wrap" id="heroWrap"><img src="{{ asset('images/chessy.jpg') }}" alt="Chessy"></div>
    </section>

    <div class="stats reveal">
        @foreach($stats as $stat)
        <div class="stat-item">
            <h3>{{ $stat->value }}</h3>
            <p>{{ $stat->label }}</p>
            @auth
            <div style="display:flex;justify-content:center;gap:6px;margin-top:8px;">
                <button onclick="openEditStat({{ $stat->id }}, '{{ addslashes($stat->value) }}', '{{ addslashes($stat->label) }}')" style="background:#fdf2f8;border:none;border-radius:50%;width:26px;height:26px;font-size:0.7rem;cursor:pointer;color:#e07aaa;">&#9998;</button>
                <form action="/stats/{{ $stat->id }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus stat ini?')" style="background:#fdf2f8;border:none;border-radius:50%;width:26px;height:26px;font-size:0.7rem;cursor:pointer;color:#b91c1c;">&#128465;</button>
                </form>
            </div>
            @endauth
        </div>
        @endforeach
        @auth
        <div class="stat-item">
            <button onclick="toggleEl('add-stat-form')" style="background:none;border:2px dashed #e07aaa;border-radius:12px;color:#e07aaa;padding:12px 20px;font-size:1.4rem;cursor:pointer;line-height:1;">+</button>
            <div id="add-stat-form" style="display:none;margin-top:8px;">
                <form action="/stats" method="POST">
                    @csrf
                    <input type="text" name="value" placeholder="Angka / Teks" required style="width:100%;padding:5px 8px;border:1.5px solid #fbcfe8;border-radius:8px;font-size:0.82rem;margin-bottom:6px;font-family:'Poppins',sans-serif;box-sizing:border-box;">
                    <input type="text" name="label" placeholder="Deskripsi" required style="width:100%;padding:5px 8px;border:1.5px solid #fbcfe8;border-radius:8px;font-size:0.82rem;margin-bottom:6px;font-family:'Poppins',sans-serif;box-sizing:border-box;">
                    <div style="display:flex;gap:6px;">
                        <button type="submit" style="flex:1;background:#e07aaa;color:#fff;border:none;border-radius:8px;padding:6px;font-size:0.82rem;cursor:pointer;font-family:'Poppins',sans-serif;">Tambah</button>
                        <button type="button" onclick="toggleEl('add-stat-form')" style="flex:1;background:#f3f0f8;color:#9b8bb0;border:none;border-radius:8px;padding:6px;font-size:0.82rem;cursor:pointer;font-family:'Poppins',sans-serif;">Batal</button>
                    </div>
                </form>
            </div>
        </div>
        @endauth
    </div>

    @auth
    {{-- Modal edit stat ngambang --}}
    <div id="modal-edit-stat" style="display:none;position:fixed;inset:0;z-index:400;align-items:center;justify-content:center;">
        <div onclick="closeEditStat()" style="position:absolute;inset:0;background:rgba(74,63,107,0.35);"></div>
        <div style="position:relative;background:#fff;border-radius:20px;padding:28px 32px;width:90%;max-width:340px;box-shadow:0 12px 48px rgba(74,63,107,0.18);">
            <p style="font-weight:600;color:#4a3f6b;margin-bottom:16px;font-family:'Poppins',sans-serif;">Edit Stat</p>
            <form id="form-edit-stat" action="" method="POST">
                @csrf
                <input type="text" id="edit-stat-value" name="value" placeholder="Angka / Teks" required style="width:100%;padding:9px 13px;border:1.5px solid #fbcfe8;border-radius:10px;font-size:0.85rem;margin-bottom:10px;font-family:'Poppins',sans-serif;box-sizing:border-box;outline:none;">
                <input type="text" id="edit-stat-label" name="label" placeholder="Deskripsi" required style="width:100%;padding:9px 13px;border:1.5px solid #fbcfe8;border-radius:10px;font-size:0.85rem;margin-bottom:14px;font-family:'Poppins',sans-serif;box-sizing:border-box;outline:none;">
                <div style="display:flex;gap:10px;">
                    <button type="submit" style="flex:1;background:#e07aaa;color:#fff;border:none;border-radius:10px;padding:9px;font-size:0.85rem;cursor:pointer;font-family:'Poppins',sans-serif;font-weight:600;">Simpan</button>
                    <button type="button" onclick="closeEditStat()" style="flex:1;background:#f3f0f8;color:#9b8bb0;border:none;border-radius:10px;padding:9px;font-size:0.85rem;cursor:pointer;font-family:'Poppins',sans-serif;font-weight:600;">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endauth

    {{-- SECTION: What's the Lore --}}
    <section class="section" id="lore">
        <div class="section-header reveal">
            <h2>What's the Lore?</h2>
            <p>A little about us, a little about our stories, and everything that makes our characters who they are.</p>
        </div>

        @auth
        <div style="text-align:center;margin-bottom:28px;">
            <button onclick="toggleEl('add-post-form')" style="background:#e07aaa;color:#fff;padding:9px 22px;border-radius:20px;border:none;font-family:'Poppins',sans-serif;font-weight:600;font-size:0.85rem;cursor:pointer;">+ Tambah Post</button>
        </div>
        <div id="add-post-form" style="display:none;background:#fff;border-radius:16px;padding:24px;margin-bottom:32px;box-shadow:0 4px 15px rgba(224,122,170,0.1);">
            <form action="/posts" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                    <input type="text" name="tag" placeholder="Tag" required class="edit-input" style="margin-bottom:0;">
                    <input type="text" name="meta" placeholder="Meta" required class="edit-input" style="margin-bottom:0;">
                </div>
                <input type="text" name="title" placeholder="Judul" required class="edit-input">
                <textarea name="description" placeholder="Deskripsi singkat" required rows="2" class="edit-input" style="resize:none;"></textarea>
                <textarea name="content" placeholder="Isi cerita / tulisan lengkap..." rows="4" class="edit-input" style="resize:vertical;"></textarea>
                <input type="file" name="image" accept="image/*" style="margin-bottom:12px;font-size:0.85rem;">
                <button type="submit" class="edit-btn">Simpan</button>
            </form>
        </div>
        @endauth

        <div class="posts-grid reveal">
            @foreach($posts as $post)
            <div class="post-card">
                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" alt="" class="post-thumb-img">
                @else
                    <div class="post-thumb thumb-2" style="font-size:3rem;">&#128221;</div>
                @endif
                <div class="post-body">
                    <span class="post-tag">{{ $post->tag }}</span>
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->description }}</p>
                    <div class="post-meta"><span>{{ $post->meta }}</span></div>
                </div>
                <div style="display:flex;gap:8px;padding:0 4px 12px;">
                    <a href="/posts/{{ $post->id }}" class="btn-blue" style="display:inline-block;text-decoration:none;">Baca &#8594;</a>
                    @auth
                    <button onclick="toggleEl('edit-post-{{ $post->id }}')" class="btn-blue">Edit</button>
                    @endauth
                </div>
                @auth
                <div id="edit-post-{{ $post->id }}" style="display:none;padding:0 4px 12px;">
                    <form action="/posts/{{ $post->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="tag" value="{{ $post->tag }}" class="edit-input">
                        <input type="text" name="title" value="{{ $post->title }}" class="edit-input">
                        <textarea name="description" rows="2" class="edit-input" style="resize:none;">{{ $post->description }}</textarea>
                        <input type="text" name="meta" value="{{ $post->meta }}" class="edit-input">
                        <input type="file" name="image" accept="image/*" style="margin-bottom:8px;font-size:0.82rem;">
                        <div style="display:flex;gap:8px;">
                            <button type="submit" class="edit-btn">Simpan</button>
                            <button type="button" onclick="toggleEl('edit-post-{{ $post->id }}')" class="edit-btn" style="background:#f3f0f8;color:#9b8bb0;">Batal</button>
                        </div>
                    </form>
                </div>
                @endauth
            </div>
            @endforeach
        </div>
    </section>

    {{-- SECTION: OFF THE RECORD --}}
    <section class="section categories" id="record">
        <div class="section-header reveal">
            <h2>OFF THE RECORD &#127902;</h2>
            <p>Names, habits, and random things in between.</p>
        </div>

        @auth
        <div style="text-align:center;margin-bottom:28px;">
            <button onclick="toggleEl('add-card-form')" style="background:#3b82f6;color:#fff;padding:9px 22px;border-radius:20px;border:none;font-family:'Poppins',sans-serif;font-weight:600;font-size:0.85rem;cursor:pointer;">+ Tambah Card</button>
        </div>
        <div id="add-card-form" style="display:none;background:#fff;border-radius:16px;padding:24px;margin-bottom:32px;box-shadow:0 4px 15px rgba(147,197,253,0.15);">
            <form action="/cards" method="POST">
                @csrf
                <div class="edit-input-grid" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:12px;">
                    <input type="text" name="icon" placeholder="Icon (emoji)" required class="edit-input" style="margin-bottom:0;">
                    <input type="text" name="title" placeholder="Judul" required class="edit-input" style="margin-bottom:0;">
                    <input type="text" name="subtitle" placeholder="Subtitle" required class="edit-input" style="margin-bottom:0;">
                </div>
                <button type="submit" class="edit-btn">Simpan</button>
            </form>
        </div>
        @endauth

        <div class="categories-grid center-2 reveal">
            @foreach($cards as $card)
            <a href="/cards/{{ $card->id }}" style="text-decoration:none;">
                <div class="category-card">
                    <div class="category-icon">{{ $card->icon }}</div>
                    <h4>{{ $card->title }}</h4>
                    <p>{{ $card->subtitle }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <section class="newsletter reveal">
        <h2>THE MESSAGE BOX! &#128140;</h2>
        <p>Got something to say? Leave a little message.</p>
        <a href="/pesan" style="display:inline-block;margin-top:20px;background:#4a3f6b;color:#fff;padding:13px 32px;border-radius:25px;text-decoration:none;font-family:'Poppins',sans-serif;font-weight:600;font-size:0.9rem;">Open Message Box &#128140;</a>

        @auth
        <div style="margin-top:24px;">
            <a href="/pesan" style="display:inline-block;background:rgba(255,255,255,0.2);color:#fff;padding:10px 24px;border-radius:20px;text-decoration:none;font-family:'Poppins',sans-serif;font-weight:600;font-size:0.85rem;">Lihat & Balas Pesan &#128172;</a>
        </div>
        @endauth
    </section>

    <footer>
        <div class="logo">our<span>.keepsake</span></div>
        <div class="footer-links">
            <a href="https://www.instagram.com/adventuraven">@adventuraven</a>
            <a href="https://www.instagram.com/chezzyv._">@chezzyv._</a>
        </div>
        <p>&#169; 2026 Our Keepsake. LOVE Y'ALL.</p>
    </footer>

    <script>
        // Tilt effect
        var heroWrap = document.getElementById('heroWrap');
        if (heroWrap) {
            heroWrap.addEventListener('mousemove', function(e) {
                var rect = heroWrap.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                heroWrap.style.transition = 'transform 0.08s ease, box-shadow 0.08s ease';
                heroWrap.style.transform = 'perspective(700px) rotateY(' + (x*20) + 'deg) rotateX(' + (-y*20) + 'deg) scale(1.04)';
                heroWrap.style.boxShadow = '0 32px 64px rgba(224,122,170,0.38)';
            });
            heroWrap.addEventListener('mouseleave', function() {
                heroWrap.style.transition = 'transform 0.5s ease, box-shadow 0.5s ease';
                heroWrap.style.transform = 'perspective(700px) rotateY(0deg) rotateX(0deg) scale(1)';
                heroWrap.style.boxShadow = '0 20px 60px rgba(224,122,170,0.2)';
            });
        }

        // Scroll reveal
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry, i) {
                if (entry.isIntersecting) {
                    entry.target.style.transitionDelay = (i * 0.08) + 's';
                    entry.target.classList.add('visible');
                } else {
                    entry.target.classList.remove('visible');
                    entry.target.style.transitionDelay = '0s';
                }
            });
        }, { threshold: 0.01, rootMargin: '0px 0px -50px 0px' });
        document.querySelectorAll('.reveal').forEach(function(el) { observer.observe(el); });

        function toggleEl(id) {
            var el = document.getElementById(id);
            el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }
        function openEditStat(id, value, label) {
            document.getElementById('edit-stat-value').value = value;
            document.getElementById('edit-stat-label').value = label;
            document.getElementById('form-edit-stat').action = '/stats/' + id;
            document.getElementById('modal-edit-stat').style.display = 'flex';
        }
        function closeEditStat() {
            document.getElementById('modal-edit-stat').style.display = 'none';
        }
        function openMobileMenu() {
            document.getElementById('mobileMenu').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeMobileMenu() {
            document.getElementById('mobileMenu').classList.remove('open');
            document.body.style.overflow = '';
        }

        // Dark mode
        function toggleDark() {
            document.body.classList.toggle('dark');
            localStorage.setItem('dark', document.body.classList.contains('dark') ? '1' : '0');
            document.getElementById('dark-btn').textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
        }
        if (localStorage.getItem('dark') === '1') {
            document.body.classList.add('dark');
            document.getElementById('dark-btn').textContent = '☀️';
        }

        // Notif badge polling
        function fetchNotif() {
            fetch('/inbox/unread').then(r => r.json()).then(data => {
                var badge = document.getElementById('notif-badge');
                if (!badge) return;
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-flex';
                } else {
                    badge.style.display = 'none';
                }
            }).catch(() => {});
        }
        fetchNotif();
        setInterval(fetchNotif, 15000);
    </script>

@auth
@include('partials.notif')
@endauth
</body>
</html>
