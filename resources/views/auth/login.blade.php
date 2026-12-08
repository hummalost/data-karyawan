<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Gizi Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
        <script>
        // Coba sumber foto berikutnya; kalau habis, sembunyikan foto
        function nextImage(img) {
            const list = (img.dataset.sources || '').split('|').filter(Boolean);
            if (list.length) {
                img.src = list.shift();
                img.dataset.sources = list.join('|');
            } else {
                img.onerror = null;
                img.style.display = 'none';
            }
        }
    </script>
</head>
<body>

<main class="auth">

    <!-- ========== PANEL KIRI: FOTO ========== -->
    <section class="auth-visual">
            <img class="auth-bg"
             src="{{ asset('images/hero-mbg.jpg') }}"
             data-sources="https://loremflickr.com/1000/1300/schoolchildren,lunch?lock=21|https://picsum.photos/seed/mbg-login/1000/1300"
             onerror="nextImage(this)"
             alt="">

        <div class="visual-inner">
            <a href="{{ route('landing') }}" class="logo logo-light">
                <span class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </span>
                Gizi Nusantara
            </a>

            <div class="visual-text">
                <span class="pill">Sistem Data Karyawan SPPG</span>
                <h2>Kelola tim dapur MBG dengan lebih mudah.</h2>
                <p>Catat, cari, dan pantau data seluruh karyawan SPPG, mulai dari ahli gizi hingga tim distribusi.</p>
            </div>

            <div class="visual-stats">
                <div><strong>50</strong><span>Karyawan</span></div>
                <div><strong>6</strong><span>Bagian</span></div>
                <div><strong>10rb+</strong><span>Porsi / hari</span></div>
            </div>
        </div>
    </section>

    <!-- ========== PANEL KANAN: FORM ========== -->
    <section class="auth-form-wrap">
        <a href="{{ route('landing') }}" class="back-link">
            <svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Kembali ke beranda
        </a>

        <div class="auth-card">
            <a href="{{ route('landing') }}" class="logo mobile-logo">
                <span class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </span>
                Gizi Nusantara
            </a>

            <h1>Selamat datang kembali</h1>
            <p class="subtitle">Masuk untuk mengelola data karyawan SPPG.</p>

            {{-- Pesan sukses (misalnya setelah logout) --}}
            @if (session('status'))
                <div class="alert alert-success">
                    <svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" id="login-form" novalidate>
                @csrf

                <!-- Email -->
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap @error('email') is-invalid @enderror">
                        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 5L2 7"/></svg>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email" autofocus>
                    </div>
                    @error('email')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap @error('password') is-invalid @enderror">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan kata sandi"
                               autocomplete="current-password">
                        <button type="button" class="toggle-pass" id="toggle-pass" aria-label="Tampilkan kata sandi">
                            <svg viewBox="0 0 24 24" id="eye-icon"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Ingat saya -->
                <label class="checkbox">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="box">
                        <svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    Ingat saya
                </label>

                <button type="submit" class="btn btn-dark btn-block" id="login-btn">
                    <span class="btn-text">Masuk</span>
                    <svg class="btn-arrow" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    <span class="spinner"></span>
                </button>
            </form>

            <div class="demo-box">
                <strong>Akun demo</strong>
                <span>admin@mbg.test &nbsp;·&nbsp; password123</span>
            </div>
        </div>

        <p class="auth-footer">&copy; {{ date('Y') }} Kelompok 5 Teknik Informatika</p>
    </section>

</main>

<script>
    // Tampilkan / sembunyikan kata sandi
    const passInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-pass');
    const eyeIcon   = document.getElementById('eye-icon');
    const eyeOpen   = '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>';
    const eyeClosed = '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="m2 2 20 20"/>';

    toggleBtn.addEventListener('click', () => {
        const hidden = passInput.type === 'password';
        passInput.type = hidden ? 'text' : 'password';
        eyeIcon.innerHTML = hidden ? eyeClosed : eyeOpen;
        toggleBtn.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    // Efek loading saat tombol Masuk ditekan
    document.getElementById('login-form').addEventListener('submit', () => {
        const btn = document.getElementById('login-btn');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>

</body>
</html>