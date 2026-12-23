<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; min-height: 100vh; }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; text-decoration: none; }
        .logo span { color: #93c5fd; }
        .back-btn { background: #fdf2f8; color: #e07aaa; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.85rem; border: 1.5px solid #fbcfe8; }

        .hero { background: linear-gradient(135deg, #e07aaa, #93c5fd); padding: 48px 60px; text-align: center; color: #fff; }
        .hero h1 { font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 6px; }
        .hero p { font-size: 0.9rem; opacity: 0.88; }

        .container { max-width: 640px; margin: 0 auto; padding: 48px 20px 80px; }

        .section-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #c4b5d4; margin-bottom: 16px; }

        .user-card { background: #fff; border-radius: 24px; padding: 28px 32px; margin-bottom: 20px; box-shadow: 0 4px 24px rgba(224,122,170,0.08); border: 1px solid #fce7f3; }
        .user-header { display: flex; align-items: center; gap: 14px; margin-bottom: 24px; }
        .user-avatar { width: 52px; height: 52px; border-radius: 50%; object-fit: cover; border: 2px solid #fbcfe8; flex-shrink: 0; }
        .user-avatar-placeholder { width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, #e07aaa, #93c5fd); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 700; color: #fff; flex-shrink: 0; }
        .user-info .name { font-size: 1rem; font-weight: 700; color: #4a3f6b; }
        .user-info .meta { font-size: 0.75rem; color: #c4b5d4; margin-top: 2px; }
        .badge-admin { background: linear-gradient(135deg, #e07aaa, #f9a8d4); color: #fff; font-size: 0.65rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 1px; text-transform: uppercase; margin-left: 8px; }

        .pw-row { display: flex; gap: 10px; align-items: flex-end; }
        .pw-row input { flex: 1; padding: 11px 16px; border-radius: 14px; border: 1.5px solid #fbcfe8; font-family: 'Poppins', sans-serif; font-size: 0.88rem; outline: none; color: #4a3f6b; background: #fdf2f8; transition: border 0.2s; }
        .pw-row input:focus { border-color: #e07aaa; background: #fff; }
        .pw-row button { background: #e07aaa; color: #fff; padding: 11px 22px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.85rem; cursor: pointer; white-space: nowrap; transition: background 0.2s; }
        .pw-row button:hover { background: #c4527e; }
        .pw-confirm { margin-top: 10px; }
        .pw-confirm input { width: 100%; padding: 11px 16px; border-radius: 14px; border: 1.5px solid #fbcfe8; font-family: 'Poppins', sans-serif; font-size: 0.88rem; outline: none; color: #4a3f6b; background: #fdf2f8; transition: border 0.2s; }
        .pw-confirm input:focus { border-color: #e07aaa; background: #fff; }
        .pw-label { font-size: 0.78rem; font-weight: 600; color: #9b8bb0; margin-bottom: 6px; display: block; }

        .error-list { background: #fee2e2; color: #b91c1c; padding: 10px 16px; border-radius: 12px; font-size: 0.82rem; margin-bottom: 16px; }

        .toast { position: fixed; top: 24px; right: 24px; background: #4a3f6b; color: #fff; padding: 12px 22px; border-radius: 14px; font-size: 0.83rem; font-weight: 500; z-index: 999; box-shadow: 0 6px 24px rgba(74,63,107,0.22); opacity: 0; transform: translateY(-10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }

        @media (max-width: 600px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.6rem; }
            .hero { padding: 36px 20px; }
            .user-card { padding: 22px 18px; }
        }
        /* Dark Mode */
        body.dark { background: #1a1625; color: #f0e6ff; }
        body.dark nav { background: linear-gradient(135deg, #2d2640 0%, #1e2a3a 100%); }
        body.dark .user-card { background: #2d2640; border-color: #3d3456; }
        body.dark .user-info .name { color: #f0e6ff; }
        body.dark .pw-row input { background: #1a1625; border-color: #3d3456; color: #f0e6ff; }
        body.dark .pw-confirm input { background: #1a1625; border-color: #3d3456; color: #f0e6ff; }
        body.dark .section-label { color: #6b5f8a; }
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

<div class="hero">
    <h1>⚙️ Admin Panel</h1>
    <p>Kelola akun & password pengguna.</p>
</div>

<div class="container">
    <div class="section-label">👥 Kelola Pengguna</div>

    @if($errors->any())
    <div class="error-list">{{ $errors->first() }}</div>
    @endif

    @foreach($users as $user)
    <div class="user-card">
        <div class="user-header">
            @if($user->avatar)
                <img src="{{ Storage::url($user->avatar) }}" class="user-avatar">
            @else
                <div class="user-avatar-placeholder">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif
            <div class="user-info">
                <div class="name">
                    {{ $user->display_name ?: $user->name }}
                    @if($user->is_admin)<span class="badge-admin">Admin</span>@endif
                </div>
                <div class="meta">&#64;{{ $user->name }} · {{ $user->email }}</div>
            </div>
        </div>

        <form action="/admin/users/{{ $user->id }}/password" method="POST">
            @csrf
            <span class="pw-label">🔐 Ganti Password</span>
            <div class="pw-row">
                <input type="password" name="password" placeholder="Password baru..." required minlength="6">
                <button type="submit">Simpan</button>
            </div>
            <div class="pw-confirm">
                <input type="password" name="password_confirmation" placeholder="Konfirmasi password..." required>
            </div>
        </form>
    </div>
    @endforeach
</div>

<div class="container" style="padding-top:0;">
    <div class="section-label">📋 Riwayat Perubahan Credentials</div>
    <div class="user-card">
        @if($credentialHistories->isEmpty())
            <p style="font-size:0.83rem;color:#c4b5d4;text-align:center;padding:8px 0;">Belum ada perubahan credentials.</p>
        @else
        <div style="overflow-x:auto;">
            <table class="cred-table">
                <thead>
                    <tr>
                        <th>Siapa</th>
                        <th>Username Lama</th>
                        <th>Username Baru</th>
                        <th>Password Baru</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($credentialHistories as $h)
                    <tr>
                        <td>
                            @if(str_contains(strtolower($h->user->name), 'chessy'))
                                <span class="badge-who badge-chessy">chessy</span>
                            @else
                                <span class="badge-who badge-raden">raden</span>
                            @endif
                        </td>
                        <td>{{ $h->old_username }}</td>
                        <td>{{ $h->new_username }}</td>
                        <td>{{ $h->new_password ?? '-' }}</td>
                        <td style="color:#c4b5d4;">{{ $h->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<script>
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
