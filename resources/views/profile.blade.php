<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile — Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; min-height: 100vh; }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; text-decoration: none; }
        .logo span { color: #93c5fd; }
        .back-btn { background: #fdf2f8; color: #e07aaa; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.85rem; border: 1.5px solid #fbcfe8; }

        .container { max-width: 560px; margin: 0 auto; padding: 52px 20px 80px; }

        .profile-card { background: #fff; border-radius: 28px; padding: 40px; box-shadow: 0 4px 32px rgba(224,122,170,0.1); border: 1px solid #fce7f3; margin-bottom: 24px; }
        .card-title { font-size: 0.75rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #c4b5d4; margin-bottom: 24px; }

        .avatar-section { display: flex; flex-direction: column; align-items: center; margin-bottom: 32px; }
        .avatar-wrap { position: relative; width: 110px; height: 110px; margin-bottom: 14px; }
        .avatar-img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid #fbcfe8; }
        .avatar-placeholder { width: 110px; height: 110px; border-radius: 50%; background: linear-gradient(135deg, #e07aaa, #93c5fd); display: flex; align-items: center; justify-content: center; font-size: 2.4rem; font-weight: 700; color: #fff; border: 3px solid #fbcfe8; }
        .avatar-edit-btn { position: absolute; bottom: 4px; right: 4px; background: #e07aaa; color: #fff; border: none; border-radius: 50%; width: 30px; height: 30px; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(224,122,170,0.4); }
        .avatar-name { font-size: 1.1rem; font-weight: 700; color: #4a3f6b; }
        .avatar-sub { font-size: 0.78rem; color: #c4b5d4; margin-top: 2px; }

        label { font-size: 0.82rem; font-weight: 600; color: #4a3f6b; display: block; margin-bottom: 6px; }
        input[type=text], input[type=password] { width: 100%; padding: 12px 16px; border-radius: 14px; border: 1.5px solid #fbcfe8; font-family: 'Poppins', sans-serif; font-size: 0.9rem; outline: none; color: #4a3f6b; background: #fdf2f8; margin-bottom: 16px; transition: border 0.2s; }
        input[type=text]:focus, input[type=password]:focus { border-color: #e07aaa; background: #fff; }
        input[type=file] { display: none; }

        .btn-save { background: #e07aaa; color: #fff; padding: 12px 32px; border-radius: 22px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.9rem; cursor: pointer; width: 100%; transition: background 0.2s; }
        .btn-save:hover { background: #c4527e; }
        .btn-remove { background: none; border: none; color: #f9a8d4; font-family: 'Poppins', sans-serif; font-size: 0.78rem; cursor: pointer; margin-top: 6px; }

        .partner-card { background: linear-gradient(135deg, #eff6ff, #fdf2f8); border-radius: 28px; padding: 32px 40px; border: 1px solid #bfdbfe; display: flex; align-items: center; gap: 20px; }
        .partner-avatar { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 3px solid #93c5fd; flex-shrink: 0; }
        .partner-avatar-placeholder { width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg, #93c5fd, #e07aaa); display: flex; align-items: center; justify-content: center; font-size: 1.6rem; font-weight: 700; color: #fff; flex-shrink: 0; }
        .partner-info .name { font-size: 1rem; font-weight: 700; color: #4a3f6b; }
        .partner-info .sub { font-size: 0.78rem; color: #93c5fd; margin-top: 2px; }

        .toast { position: fixed; top: 24px; right: 24px; background: #4a3f6b; color: #fff; padding: 12px 22px; border-radius: 14px; font-size: 0.83rem; font-weight: 500; z-index: 999; box-shadow: 0 6px 24px rgba(74,63,107,0.22); opacity: 0; transform: translateY(-10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }

        @media (max-width: 600px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.6rem; }
            .profile-card { padding: 28px 20px; }
        }
        /* Dark Mode */
        body.dark { background: #1a1625; color: #f0e6ff; }
        body.dark nav { background: linear-gradient(135deg, #2d2640 0%, #1e2a3a 100%); }
        body.dark .profile-card { background: #2d2640; border-color: #3d3456; }
        body.dark label { color: #c4b5d4; }
        body.dark input[type=text], body.dark input[type=password] { background: #1a1625; border-color: #3d3456; color: #f0e6ff; }
        body.dark input[type=text]:focus, body.dark input[type=password]:focus { background: #2d2640; }
        body.dark .partner-card { background: linear-gradient(135deg, #1e2a3a, #2d2640); border-color: #3d4f6b; }
        body.dark .partner-info .name { color: #f0e6ff; }
        .dark-toggle { background: none; border: 1.5px solid #fbcfe8; border-radius: 20px; padding: 7px 14px; font-size: 0.85rem; cursor: pointer; color: #e07aaa; font-family: 'Poppins', sans-serif; font-weight: 600; }
        body.dark .dark-toggle { border-color: #4a3f6b; color: #c4b5d4; }
        .cred-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
        .cred-table th { text-align: left; padding: 10px 12px; color: #c4b5d4; font-weight: 600; border-bottom: 1.5px solid #fce7f3; }
        .cred-table td { padding: 10px 12px; border-bottom: 1px solid #fdf2f8; color: #4a3f6b; vertical-align: middle; }
        .cred-table tr:last-child td { border-bottom: none; }
        .badge-who { padding: 2px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; }
        .badge-raden { background: #eff6ff; color: #3b82f6; }
        .badge-chessy { background: #fdf2f8; color: #e07aaa; }
        body.dark .cred-table th { color: #7c6fcd; border-color: #3d3456; }
        body.dark .cred-table td { color: #c4b5d4; border-color: #2d2640; }
        body.dark .badge-raden { background: #1e2a3a; color: #93c5fd; }
        body.dark .badge-chessy { background: #2d1e2a; color: #f9a8d4; }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">our<span>.keepsake</span></a>
    <div style="display:flex;gap:8px;align-items:center;">
        <button class="dark-toggle" onclick="toggleDark()" id="dark-btn">🌙</button>
        <a href="/inbox" class="back-btn" style="position:relative;">← Inbox <span class="notif-badge" style="display:none;position:absolute;top:-6px;right:-6px;background:#e07aaa;color:#fff;border-radius:50%;width:18px;height:18px;font-size:0.65rem;font-weight:700;align-items:center;justify-content:center;"></span></a>
    </div>
</nav>

@if(session('success'))
<div class="toast" id="toast">{{ session('success') }}</div>
@endif

<div class="container">

    {{-- My Profile --}}
    <div class="profile-card">
        <div class="card-title">✨ Profil Kamu</div>

        <div class="avatar-section">
            <div class="avatar-wrap">
                @if(auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" class="avatar-img" id="avatar-preview">
                @else
                    <div class="avatar-placeholder" id="avatar-preview">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                @endif
                <button type="button" class="avatar-edit-btn" onclick="document.getElementById('avatar-input').click()">✏️</button>
            </div>
            <div class="avatar-name">{{ auth()->user()->display_name ?: auth()->user()->name }}</div>
            <div class="avatar-sub" id="username-display" style="display:flex;align-items:center;gap:4px;">
                &#64;<span id="username-text">{{ auth()->user()->name }}</span>
                <button type="button" onclick="editUsername()" style="background:none;border:none;cursor:pointer;font-size:0.75rem;">✏️</button>
            </div>
            <form id="username-form" method="POST" action="{{ url('/profile/credentials') }}" style="display:none;margin-top:6px;width:100%;max-width:260px;">
                @csrf
                <div style="display:flex;gap:6px;align-items:center;">
                    <input type="text" name="username" id="username-input" value="{{ auth()->user()->name }}" style="margin-bottom:0;padding:6px 12px;font-size:0.82rem;flex:1;border-radius:10px;border:1.5px solid #fbcfe8;outline:none;font-family:'Poppins',sans-serif;color:#4a3f6b;background:#fdf2f8;">
                    <button type="submit" style="background:#e07aaa;color:#fff;border:none;border-radius:10px;padding:6px 14px;font-size:0.78rem;font-weight:600;cursor:pointer;white-space:nowrap;">Simpan</button>
                    <button type="button" onclick="cancelUsername()" style="background:none;border:none;color:#c4b5d4;font-size:0.78rem;cursor:pointer;">Batal</button>
                </div>
            </form>
        </div>

        <form action="/profile" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="avatar" id="avatar-input" accept="image/*" onchange="previewAvatar(this)">
            <label>Nama Tampilan</label>
            <input type="text" name="display_name" value="{{ auth()->user()->display_name ?: auth()->user()->name }}" placeholder="Nama yang ditampilkan...">
            <button type="submit" class="btn-save">Simpan Perubahan</button>
        </form>

        @if(auth()->user()->avatar)
        <form action="/profile/avatar" method="POST" style="text-align:center;">
            @csrf @method('DELETE')
            <button type="submit" class="btn-remove">Hapus foto profil</button>
        </form>
        @endif
    </div>

    {{-- Ubah Credentials --}}
    @if(str_contains(strtolower(auth()->user()->name), 'chessy'))
    <div class="profile-card" style="margin-top:0;">
        <div class="card-title">🔐 Ubah Password</div>
        <form action="{{ url('/profile/credentials') }}" method="POST">
            @csrf
            <input type="hidden" name="username" value="{{ auth()->user()->name }}">
            <label>Password Baru</label>
            <div style="position:relative;">
                <input type="password" name="password" id="pass1" placeholder="Password baru..." style="padding-right:44px;">
                <button type="button" onclick="togglePass('pass1', this)" style="position:absolute;right:14px;top:38%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1rem;color:#c4b5d4;">👁️</button>
            </div>
            @error('password')<p style="color:#e07aaa;font-size:0.78rem;margin-top:-12px;margin-bottom:12px;">{{ $message }}</p>@enderror
            <label>Konfirmasi Password</label>
            <div style="position:relative;">
                <input type="password" name="password_confirmation" id="pass2" placeholder="Ulangi password..." style="padding-right:44px;">
                <button type="button" onclick="togglePass('pass2', this)" style="position:absolute;right:14px;top:38%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1rem;color:#c4b5d4;">👁️</button>
            </div>
            <button type="submit" class="btn-save" style="background:#7c6fcd;">Simpan Password</button>
        </form>
    </div>
    @endif

    {{-- Partner Profile --}}
    <div class="partner-card">
        @if($partner->avatar)
            <img src="{{ Storage::url($partner->avatar) }}" class="partner-avatar">
        @else
            <div class="partner-avatar-placeholder">{{ strtoupper(substr($partner->name, 0, 1)) }}</div>
        @endif
        <div class="partner-info">
            <div class="name">{{ $partner->display_name ?: $partner->name }}</div>
            <div class="sub">&#64;{{ $partner->name }} · partner kamu 💙</div>
        </div>
    </div>

</div>

<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
        btn.textContent = input.type === 'password' ? '👁️' : '🙈';
    }

    function editUsername() {
        document.getElementById('username-display').style.display = 'none';
        document.getElementById('username-form').style.display = 'block';
        document.getElementById('username-input').focus();
    }
    function cancelUsername() {
        document.getElementById('username-display').style.display = 'flex';
        document.getElementById('username-form').style.display = 'none';
    }

    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const wrap = document.querySelector('.avatar-wrap');
                wrap.innerHTML = `<img src="${e.target.result}" class="avatar-img" id="avatar-preview"><button type="button" class="avatar-edit-btn" onclick="document.getElementById('avatar-input').click()">✏️</button>`;
            };
            reader.readAsDataURL(input.files[0]);
        }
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

    var toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => toast.classList.remove('show'), 3100);
    }
</script>
<footer style="background:#2d2640;color:#a89fc0;padding:30px 48px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;font-size:0.85rem;"><div style="font-family:'Playfair Display',serif;font-style:italic;color:#f9a8d4;font-size:1.3rem;">our<span style="color:#93c5fd;">.keepsake</span></div><div style="display:flex;gap:24px;"><a href="https://www.instagram.com/adventuraven" style="color:#a89fc0;text-decoration:none;">@adventuraven</a><a href="https://www.instagram.com/chezzyv._" style="color:#a89fc0;text-decoration:none;">@chezzyv._</a></div><p>&copy; 2026 Our Keepsake. LOVE Y'ALL.</p></footer>
@auth
@include('partials.notif')
@endauth
</body>
</html>
