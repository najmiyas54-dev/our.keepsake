<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $card->title }} — Our Keepsake</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf2f8; color: #4a3f6b; min-height: 100vh; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
        .hero-section { animation: fadeUp 0.65s cubic-bezier(.22,1,.36,1) both; }
        .memories-section { animation: fadeUp 0.75s cubic-bezier(.22,1,.36,1) 0.15s both; }

        nav { background: linear-gradient(135deg, #fff5f9 0%, #f0f7ff 100%); padding: 24px 48px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 16px rgba(224,122,170,0.15); position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 2.2rem; font-weight: 700; color: #e07aaa; text-decoration: none; }
        .logo span { color: #93c5fd; }
        .back-btn { background: #fdf2f8; color: #e07aaa; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 0.85rem; border: 1.5px solid #fbcfe8; transition: all 0.2s; }
        .back-btn:hover { background: #fbcfe8; }

        /* Hero */
        .hero-section { background: linear-gradient(135deg, #fdf2f8 0%, #eff6ff 100%); padding: 70px 80px; }
        .profile-wrap { display: flex; gap: 64px; align-items: flex-start; max-width: 960px; margin: 0 auto; }

        .photo-col { flex-shrink: 0; display: flex; flex-direction: column; align-items: center; gap: 16px; }
        .profile-photo { width: 260px; height: 320px; border-radius: 28px; object-fit: cover; box-shadow: 0 16px 48px rgba(224,122,170,0.2); cursor: pointer; transition: transform 0.2s; }
        .profile-photo:hover { transform: scale(1.02); }
        .profile-photo-placeholder { width: 260px; height: 320px; border-radius: 28px; background: linear-gradient(135deg, #fbcfe8, #bfdbfe); display: flex; align-items: center; justify-content: center; font-size: 5rem; box-shadow: 0 16px 48px rgba(224,122,170,0.15); }

        /* Info */
        .info-col { flex: 1; padding-top: 6px; }
        .profile-badge { display: inline-block; background: #fbcfe8; color: #be185d; padding: 5px 16px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-bottom: 12px; letter-spacing: 1px; }
        .profile-name { font-family: 'Playfair Display', serif; font-size: 2.6rem; font-weight: 700; color: #4a3f6b; line-height: 1.15; }
        .profile-nickname { font-size: 0.95rem; color: #e07aaa; font-weight: 500; margin: 4px 0 18px; }
        .profile-desc { font-size: 0.9rem; color: #7c6f9a; line-height: 1.85; margin-bottom: 28px; padding-bottom: 24px; border-bottom: 1px solid #fce7f3; }

        .tags-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
        .tag { background: linear-gradient(135deg, #e07aaa, #93c5fd); color: #fff; padding: 4px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; }

        .fields { display: flex; flex-direction: column; gap: 14px; }
        .field { }
        .field-lbl { font-size: 0.68rem; font-weight: 700; color: #d4b8cc; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 3px; }
        .field-val { font-size: 0.88rem; color: #4a3f6b; line-height: 1.65; }
        .fields-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* Divider */
        .divider { height: 1px; background: linear-gradient(90deg, #fbcfe8 0%, #bfdbfe 50%, transparent 100%); margin: 0 80px; }

        /* Memories */
        .memories-section { padding: 52px 80px 72px; max-width: 1100px; margin: 0 auto; }
        .mem-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .mem-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: #4a3f6b; }

        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .gallery-item { }
        .gallery-img { width: 100%; aspect-ratio: 4/5; object-fit: cover; border-radius: 20px; cursor: pointer; transition: transform 0.25s, box-shadow 0.25s; box-shadow: 0 6px 20px rgba(224,122,170,0.1); display: block; }
        .gallery-img:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(224,122,170,0.2); }
        .gallery-caption { font-size: 0.78rem; color: #9b8bb0; margin-top: 10px; line-height: 1.55; padding: 0 2px; }

        /* Edit panel */
        .edit-panel { background: #fff; border-radius: 18px; padding: 22px 26px; margin-bottom: 32px; box-shadow: 0 4px 20px rgba(224,122,170,0.08); border: 1px solid #fce7f3; }
        .panel-sep { border: none; border-top: 1px solid #fdf2f8; margin: 16px 0; }
        .panel-lbl { font-size: 0.72rem; font-weight: 700; color: #c4b5d4; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
        .panel-textarea { width: 100%; padding: 10px 13px; border: 1.5px solid #fbcfe8; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 0.85rem; outline: none; resize: vertical; color: #4a3f6b; background: #fdf2f8; }
        .panel-textarea:focus { border-color: #e07aaa; background: #fff; }

        /* Buttons */
        .btn-pink { background: #e07aaa; color: #fff; padding: 9px 22px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.83rem; cursor: pointer; transition: background 0.2s; }
        .btn-pink:hover { background: #c4527e; }
        .btn-soft { background: #f3f0f8; color: #9b8bb0; padding: 9px 22px; border-radius: 14px; border: none; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.83rem; cursor: pointer; }
        .btn-ghost { background: transparent; color: #e07aaa; padding: 6px 14px; border-radius: 12px; border: 1.5px solid #fbcfe8; font-family: 'Poppins', sans-serif; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-ghost:hover { background: #fdf2f8; }
        .btn-tiny { background: none; border: none; font-size: 0.72rem; color: #d4b8cc; cursor: pointer; padding: 0; margin-top: 5px; font-family: 'Poppins', sans-serif; }
        .btn-tiny:hover { color: #e07aaa; }

        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; z-index: 400; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal-bg { position: absolute; inset: 0; background: rgba(74,63,107,0.3); backdrop-filter: blur(2px); }
        .modal-box { position: relative; background: #fff; border-radius: 28px; padding: 36px 40px; width: 90%; max-width: 560px; max-height: 88vh; overflow-y: auto; box-shadow: 0 20px 64px rgba(74,63,107,0.16); }
        .modal-title { font-family: 'Playfair Display', serif; font-weight: 700; color: #4a3f6b; font-size: 1.2rem; margin-bottom: 24px; }
        .f-lbl { font-size: 0.72rem; font-weight: 700; color: #c4b5d4; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 5px; }
        .f-input { width: 100%; padding: 10px 14px; border: 1.5px solid #fbcfe8; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 0.85rem; outline: none; margin-bottom: 14px; color: #4a3f6b; background: #fdf2f8; }
        .f-input:focus { border-color: #e07aaa; background: #fff; }
        .f-textarea { width: 100%; padding: 10px 14px; border: 1.5px solid #fbcfe8; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 0.85rem; outline: none; margin-bottom: 14px; color: #4a3f6b; resize: vertical; min-height: 72px; background: #fdf2f8; }
        .f-textarea:focus { border-color: #e07aaa; background: #fff; }
        .f-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        .f-sep { border: none; border-top: 1px solid #fdf2f8; margin: 4px 0 16px; }

        /* Toast */
        .toast { position: fixed; top: 24px; right: 24px; background: #4a3f6b; color: #fff; padding: 12px 22px; border-radius: 14px; font-size: 0.83rem; font-weight: 500; z-index: 999; box-shadow: 0 6px 24px rgba(74,63,107,0.22); opacity: 0; transform: translateY(-10px); transition: all 0.3s; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateY(0); }

        /* Lightbox */
        .lightbox { display: none; position: fixed; inset: 0; z-index: 500; background: rgba(0,0,0,0.88); align-items: center; justify-content: center; }
        .lightbox.open { display: flex; }
        .lightbox img { max-width: 90vw; max-height: 90vh; border-radius: 16px; }
        .lightbox-close { position: absolute; top: 22px; right: 30px; color: #fff; font-size: 1.8rem; cursor: pointer; opacity: 0.8; }
        .lightbox-close:hover { opacity: 1; }

        @media (max-width: 768px) {
            nav { padding: 14px 20px; }
            .logo { font-size: 1.6rem; }
            .hero-section { padding: 32px 20px; }
            .profile-wrap { flex-direction: column; align-items: center; gap: 28px; }
            .info-col { width: 100%; padding-top: 0; }
            .profile-photo, .profile-photo-placeholder { width: 200px; height: 250px; }
            .profile-name { font-size: 1.9rem; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
            .fields-row { grid-template-columns: 1fr; }
            .memories-section { padding: 32px 20px 60px; }
            .divider { margin: 0 20px; }
            .modal-box { padding: 24px 20px; }
            .f-grid { grid-template-columns: 1fr; gap: 0; }
        }
        @media (max-width: 480px) {
            .gallery-grid { grid-template-columns: 1fr; }
            .profile-photo, .profile-photo-placeholder { width: 160px; height: 200px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">our<span>.keepsake</span></a>
    <a href="/" class="back-btn">&#8592; Back</a>
</nav>

@if(session('success'))
<div class="toast" id="toast">{{ session('success') }}</div>
@endif

{{-- Profile --}}
<div class="hero-section">
    <div class="profile-wrap">

        <div class="photo-col">
            @if($card->profile_image)
                <img src="{{ asset('storage/'.$card->profile_image) }}" alt="" class="profile-photo" onclick="openLightbox('{{ asset('storage/'.$card->profile_image) }}')">
            @else
                <div class="profile-photo-placeholder">{{ $card->icon }}</div>
            @endif
            @auth
            <button onclick="openEditModal()" class="btn-ghost">&#9998; Edit Profil</button>
            @endauth
        </div>

        <div class="info-col">
            <span class="profile-badge">{{ $card->icon }} {{ $card->subtitle }}</span>
            <div class="profile-name">{{ $card->full_name ?: $card->title }}</div>
            @if($card->nickname)
            <div class="profile-nickname">"{{ $card->nickname }}"</div>
            @endif

            @if($card->description)
            <p class="profile-desc">{{ $card->description }}</p>
            @endif

            @if($card->mbti)
            <div class="tags-row">
                <span class="tag">{{ $card->mbti }}</span>
            </div>
            @endif

            <div class="fields">
                @if($card->favorite_things)
                <div class="field">
                    <div class="field-lbl">Favorite Things</div>
                    <div class="field-val">{{ $card->favorite_things }}</div>
                </div>
                @endif
                @if($card->favorite_music)
                <div class="field">
                    <div class="field-lbl">Favorite Music</div>
                    <div class="field-val">{{ $card->favorite_music }}</div>
                </div>
                @endif
                @if($card->likes || $card->dislikes)
                <div class="fields-row">
                    @if($card->likes)
                    <div class="field">
                        <div class="field-lbl">Likes</div>
                        <div class="field-val">{{ $card->likes }}</div>
                    </div>
                    @endif
                    @if($card->dislikes)
                    <div class="field">
                        <div class="field-lbl">Dislikes</div>
                        <div class="field-val">{{ $card->dislikes }}</div>
                    </div>
                    @endif
                </div>
                @endif
                @if($card->habits)
                <div class="field">
                    <div class="field-lbl">Little Habits</div>
                    <div class="field-val">{{ $card->habits }}</div>
                </div>
                @endif
                @if($card->random_facts)
                <div class="field">
                    <div class="field-lbl">Random Facts</div>
                    <div class="field-val">{{ $card->random_facts }}</div>
                </div>
                @endif
                @if(!$card->mbti && !$card->favorite_things && !$card->favorite_music && !$card->likes && !$card->dislikes && !$card->habits && !$card->random_facts && !$card->description)
                <p style="color:#d4b8cc;font-style:italic;font-size:0.85rem;">Belum ada info. Klik "Edit Profil" untuk mengisi.</p>
                @endif
            </div>
        </div>

    </div>
</div>

<div class="divider"></div>

{{-- Memories --}}
<div class="memories-section">
    <div class="mem-header">
        <div class="mem-title">
            @if(str_contains($card->title, 'Raden'))
                🎸 Raden's Vibes
            @elseif(str_contains($card->title, 'Chessy'))
                🎤 Chessy's Vibes
            @else
                &#127902; Memories
            @endif
        </div>
        @auth
        <button onclick="toggleEl('memories-edit')" class="btn-ghost">+ Tambah Foto</button>
        @endauth
    </div>

    @auth
    <div id="memories-edit" style="display:none;">
        <div class="edit-panel">
            <div class="panel-lbl">Tambah Foto</div>
            <form action="/cards/{{ $card->id }}/images" method="POST" enctype="multipart/form-data" style="margin-top:6px;">
                @csrf
                <input type="file" name="image" accept="image/*" required style="font-size:0.82rem;display:block;margin-bottom:10px;">
                <textarea name="caption" rows="2" placeholder="Caption foto (opsional)..." class="panel-textarea" style="min-height:48px;"></textarea>
                <div style="display:flex;gap:8px;margin-top:10px;">
                    <button type="submit" class="btn-pink">Upload</button>
                    <button type="button" onclick="toggleEl('memories-edit')" class="btn-soft">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endauth

    @if($card->images->count() > 0)
    <div class="gallery-grid">
        @foreach($card->images as $img)
        <div class="gallery-item">
            <div style="position:relative;">
                <img src="{{ asset('storage/'.$img->image) }}" alt="" class="gallery-img" onclick="openLightbox('{{ asset('storage/'.$img->image) }}')">
                @auth
                <form action="/card-images/{{ $img->id }}" method="POST" style="position:absolute;top:10px;right:10px;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus foto ini?')" style="background:rgba(255,255,255,0.92);border:none;border-radius:50%;width:30px;height:30px;font-size:0.78rem;cursor:pointer;color:#b91c1c;box-shadow:0 2px 10px rgba(0,0,0,0.12);">&#10005;</button>
                </form>
                @endauth
            </div>
            @if($img->caption)
            <p class="gallery-caption">{{ $img->caption }}</p>
            @endif
            @auth
            <div id="edit-caption-{{ $img->id }}" style="display:none;margin-top:8px;">
                <form action="/card-images/{{ $img->id }}" method="POST">
                    @csrf
                    <textarea name="caption" rows="2" class="panel-textarea" style="min-height:44px;font-size:0.8rem;">{{ $img->caption }}</textarea>
                    <div style="display:flex;gap:6px;margin-top:6px;">
                        <button type="submit" class="btn-pink" style="font-size:0.78rem;padding:6px 14px;">Simpan</button>
                        <button type="button" onclick="toggleEl('edit-caption-{{ $img->id }}')" class="btn-soft" style="font-size:0.78rem;padding:6px 14px;">Batal</button>
                    </div>
                </form>
            </div>
            <button onclick="toggleEl('edit-caption-{{ $img->id }}')" class="btn-tiny">&#9998; edit caption</button>
            @endauth
        </div>
        @endforeach
    </div>
    @else
    <p style="color:#d4b8cc;font-size:0.88rem;text-align:center;padding:48px 0;font-style:italic;">Belum ada foto memories.</p>
    @endif
</div>

{{-- Lightbox --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close">&#10005;</span>
    <img src="" id="lightbox-img" alt="">
</div>

@auth
{{-- Modal Edit Profil --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal-bg" onclick="closeEditModal()"></div>
    <div class="modal-box">
        <div class="modal-title">Edit Profil — {{ $card->title }}</div>
        <form action="/cards/{{ $card->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="f-grid">
                <div>
                    <div class="f-lbl">Full Name</div>
                    <input type="text" name="full_name" value="{{ $card->full_name }}" placeholder="Nama lengkap" class="f-input">
                </div>
                <div>
                    <div class="f-lbl">Nickname</div>
                    <input type="text" name="nickname" value="{{ $card->nickname }}" placeholder="Panggilan" class="f-input">
                </div>
            </div>
            <div class="f-lbl">MBTI</div>
            <input type="text" name="mbti" value="{{ $card->mbti }}" placeholder="INFJ, ENFP..." class="f-input">
            <div class="f-lbl">Deskripsi Singkat</div>
            <textarea name="description" placeholder="Cerita singkat tentang diri..." class="f-textarea" style="min-height:55px;">{{ $card->description }}</textarea>
            <hr class="f-sep">
            <div class="f-lbl">Favorite Things</div>
            <textarea name="favorite_things" placeholder="Hal-hal favorit..." class="f-textarea">{{ $card->favorite_things }}</textarea>
            <div class="f-lbl">Favorite Music</div>
            <textarea name="favorite_music" placeholder="Lagu / artis favorit..." class="f-textarea">{{ $card->favorite_music }}</textarea>
            <div class="f-grid">
                <div>
                    <div class="f-lbl">Likes</div>
                    <textarea name="likes" placeholder="Suka..." class="f-textarea" style="min-height:55px;">{{ $card->likes }}</textarea>
                </div>
                <div>
                    <div class="f-lbl">Dislikes</div>
                    <textarea name="dislikes" placeholder="Nggak suka..." class="f-textarea" style="min-height:55px;">{{ $card->dislikes }}</textarea>
                </div>
            </div>
            <div class="f-lbl">Little Habits</div>
            <textarea name="habits" placeholder="Kebiasaan kecil..." class="f-textarea">{{ $card->habits }}</textarea>
            <div class="f-lbl">Random Facts</div>
            <textarea name="random_facts" placeholder="Fakta random..." class="f-textarea">{{ $card->random_facts }}</textarea>
            <hr class="f-sep">
            <div class="f-lbl">Foto Profil</div>
            <input type="file" name="profile_image" accept="image/*" style="font-size:0.82rem;margin-bottom:20px;display:block;">
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn-pink">Simpan</button>
                <button type="button" onclick="closeEditModal()" class="btn-soft">Batal</button>
            </div>
        </form>
    </div>
</div>
@endauth

<script>
    function toggleEl(id) {
        var el = document.getElementById(id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
    function openEditModal() { document.getElementById('modal-edit').classList.add('open'); }
    function closeEditModal() { document.getElementById('modal-edit').classList.remove('open'); }
    function openLightbox(src) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox').classList.add('open');
    }
    function closeLightbox() { document.getElementById('lightbox').classList.remove('open'); }

    var toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => toast.classList.remove('show'), 3100);
    }
</script>

</body>
</html>
