<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — ReKarya</title>
    <link rel="stylesheet" href="{{ asset('css/rekarya-theme.css') }}">
    <style>
        body { background: #EBF7F2; color: #1B3B4B; }
        .wrap { max-width: 720px; margin: 32px auto; padding: 0 20px 48px; }
        .card { background: #fff; border: 1px solid #D4E6DD; border-radius: 16px; padding: 24px; margin-bottom: 20px; box-shadow: 0 4px 16px rgba(13,69,101,0.06); }
        h1 { margin: 0 0 6px; color: #0D4565; font-size: 24px; font-weight: 800; }
        h2 { margin: 0 0 16px; color: #0D4565; font-size: 17px; font-weight: 800; }
        p.sub { margin: 0 0 20px; color: #5C727E; font-size: 14px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #0D4565; }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #C8E6D8;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
        }
        .btn { background: #16656E; color: #fff; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; cursor: pointer; font-family: inherit; }
        .btn:hover { background: #0D4565; }
        .alert-ok { background: #D8F0E5; color: #0D4565; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; }
        .alert-err { background: #FDECEC; color: #962E2E; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13.5px; }
        .back-link { display: inline-block; margin-bottom: 14px; color: #16656E; text-decoration: none; font-weight: 700; font-size: 13.5px; }

        /* Bagian Foto Profil */
        .avatar-row { display: flex; align-items: center; gap: 18px; margin-bottom: 18px; padding-bottom: 18px; border-bottom: 1px solid #E5EFEA; flex-wrap: wrap; }
        .avatar-preview {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: #E0F3E9;
            border: 2.5px solid #67BC8C;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            color: #0D4271;
        }
        .avatar-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .avatar-actions { display: flex; flex-direction: column; gap: 6px; }
        .btn-upload {
            display: inline-block;
            background: #E0F3E9;
            color: #0D4271;
            border: 1px solid #67BC8C;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            width: fit-content;
            margin: 0;
        }
        .btn-upload:hover { background: #CDE8DA; }
        .avatar-hint { font-size: 12px; color: #5C727E; }
    </style>
</head>
<body>
    <header class="rk-navbar">
        <a href="{{ route('home') }}" class="rk-brand">
            <div class="rk-logo-tile">
                @php $logoFile = 'images/logo-rekarya.png'; @endphp
                @if (file_exists(public_path($logoFile)))
                    <img src="{{ asset($logoFile) }}" alt="Logo ReKarya" class="rk-logo-img">
                @else
                    <svg class="rk-logo-img" viewBox="15 9 35 47" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M19.2 39.0 C14.0 29.0 20.5 20.5 32.2 18.0 C38.5 16.6 43.0 14.0 46.5 10.2 C42.5 15.0 36.5 19.2 29.8 24.5 C24.5 28.8 21.0 33.8 19.2 39.0 Z" fill="#67BC8C" />
                        <path d="M46.5 10.2 C51.0 22.0 47.0 36.5 36.5 41.8 C31.2 44.5 25.5 44.0 22.2 44.0 C21.2 47.2 21.2 50.8 21.2 53.6 C19.6 54.6 18.2 54.6 18.2 53.6 C18.2 49.0 19.2 43.8 22.2 38.8 C26.8 31.2 33.8 24.2 40.8 19.2 C42.8 17.6 44.8 15.0 46.5 10.2 Z" fill="#226D7F" />
                        <path d="M25.2 37.5 C30.2 31.0 36.8 24.5 43.2 18.8 C44.0 27.5 39.2 35.8 32.5 38.6 C29.2 39.8 26.8 39.0 25.2 37.5 Z" fill="#67BC8C" />
                    </svg>
                @endif
            </div>
            <span class="rk-brand-name">Re<span>Karya</span></span>
        </a>

        <x-profile-dropdown />
    </header>

    <main class="wrap">
        <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>
        <h1>Profil Saya</h1>
        <p class="sub">Kelola foto profil, informasi akun, dan keamanan password ReKarya Anda.</p>

        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h2>Informasi Akun</h2>
            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Upload & Preview Foto Profil -->
                <div class="avatar-row">
                    <div class="avatar-preview" id="avatarPreview">
                        @if (!empty($user->profile_picture) && file_exists(public_path($user->profile_picture)))
                            <img src="{{ asset($user->profile_picture) }}" alt="Foto Profil {{ $user->username }}" id="avatarImg">
                        @else
                            <svg id="avatarPlaceholder" width="40" height="40" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-5 0-9 2.5-9 5.5V21h18v-1.5C21 16.5 17 14 12 14Z" />
                            </svg>
                        @endif
                    </div>
                    <div class="avatar-actions">
                        <label for="profile_picture" class="btn-upload">Pilih Foto Profil</label>
                        <input
                            type="file"
                            id="profile_picture"
                            name="profile_picture"
                            accept="image/png,image/jpeg,image/webp"
                            style="display: none;"
                        >
                        <span class="avatar-hint" id="fileNameHint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>

        <div class="card">
            <h2>Ubah Password</h2>
            <form action="{{ route('account.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
                <button type="submit" class="btn">Perbarui Password</button>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const input = document.getElementById('profile_picture');
            const preview = document.getElementById('avatarPreview');
            const navAvatar = document.querySelector('.rk-dd-avatar');
            const hint = document.getElementById('fileNameHint');

            if (!input || !preview) return;

            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (hint) {
                    hint.textContent = 'File dipilih: ' + file.name + ' (klik Simpan Perubahan)';
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    const dataUrl = e.target.result;

                    // Update preview besar di kartu Informasi Akun
                    preview.innerHTML = '<img src="' + dataUrl + '" alt="Preview Foto Profil">';

                    // Update ikon bulat kecil di samping tulisan "Akun" pada navbar
                    if (navAvatar) {
                        navAvatar.innerHTML = '<img src="' + dataUrl + '" alt="Preview Foto Profil" class="rk-dd-avatar-img">';
                    }
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
</body>
</html>