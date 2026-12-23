<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fdf2f8 0%, #eff6ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 40px rgba(224, 122, 170, 0.15);
            text-align: center;
        }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2rem; font-weight: 700; color: #e07aaa; margin-bottom: 6px; }
        .logo span { color: #93c5fd; }
        .subtitle { font-size: 0.85rem; color: #9b8bb0; margin-bottom: 32px; }
        .form-group { text-align: left; margin-bottom: 16px; }
        label { font-size: 0.82rem; font-weight: 600; color: #4a3f6b; display: block; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 13px 18px;
            border-radius: 14px;
            border: 1.5px solid #fbcfe8;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            outline: none;
            color: #4a3f6b;
            background: #fdf2f8;
            transition: border 0.2s;
        }
        input:focus { border-color: #e07aaa; background: #fff; }
        .btn {
            width: 100%;
            background: #e07aaa;
            color: #fff;
            padding: 14px;
            border-radius: 25px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }
        .btn:hover { background: #c4527e; }
        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.83rem;
            margin-bottom: 18px;
        }
        .back { display: block; margin-top: 20px; font-size: 0.83rem; color: #9b8bb0; text-decoration: none; }
        .back:hover { color: #e07aaa; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">our<span>.keepsake</span></div>
        <p class="subtitle">Login to your account 🌸</p>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="chessy / raden" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="login-pass" placeholder="••••••••" required style="padding-right:44px;">
                    <button type="button" onclick="togglePass('login-pass', this)" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1rem;color:#c4b5d4;">👁️</button>
                </div>
            </div>
            <button type="submit" class="btn">Masuk →</button>
        </form>

        <a href="/" class="back">← Kembali ke beranda</a>
    </div>
    <script>
        function togglePass(id, btn) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.textContent = input.type === 'password' ? '👁️' : '🙈';
        }
    </script>
</body>
</html>
