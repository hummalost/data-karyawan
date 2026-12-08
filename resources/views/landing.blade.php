<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gizi Nusantara — Makan Bergizi Gratis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <!-- Menandai JS aktif, supaya animasi scroll hanya berjalan kalau JS menyala -->
        <script>
        document.documentElement.classList.add('js');

        // Urutan cadangan: data-alt → Picsum → kotak placeholder
        function imgFallback(img, label) {
            const step = Number(img.dataset.step || 0);
            img.dataset.step = step + 1;

            if (step === 0 && img.dataset.alt) {
                img.src = img.dataset.alt;
            } else if (step <= 1) {
                img.src = 'https://picsum.photos/seed/' + encodeURIComponent(label) + '/800/800';
            } else {
                img.onerror = null;
                img.src = 'https://placehold.co/800x600/dff3e2/14532d?text=' + encodeURIComponent(label);
            }
        }
    </script>
</head>
<body>

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="#beranda" class="logo">
                <span class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </span>
                Gizi Nusantara
            </a>

            <input type="checkbox" id="menu-toggle" class="menu-toggle">
            <label for="menu-toggle" class="hamburger" aria-label="Buka menu">
                <span></span><span></span><span></span>
            </label>

            <nav class="nav-menu">
                <div class="nav-links">
                    <a href="#beranda">Beranda</a>
                    <a href="#program">Program</a>
                    <a href="#menu">Menu</a>
                    <a href="#cara-kerja">Cara kerja</a>
                    <a href="#kontak">Kontak</a>
                </div>
                <a href="{{ route('login') }}" class="btn btn-dark nav-btn">
                    Masuk
                    <svg viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg>
                </a>
            </nav>
        </div>
    </header>

    <!-- ================= HERO ================= -->
    <section class="hero" id="beranda">
        <div class="container hero-inner">
            <div class="hero-text">
                <span class="hero-badge anim-up" style="--d: .1s">
                    <span class="badge-icon">
                        <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                    </span>
                    Mendukung program Makan Bergizi Gratis
                </span>

                <h1 class="anim-up" style="--d: .25s">Makanan sehat untuk <span>generasi emas Indonesia</span></h1>

                <p class="anim-up" style="--d: .4s">
                    Kami menghadirkan makanan bergizi seimbang, aman, dan lezat untuk
                    siswa—dari bahan lokal terbaik hingga tiba di meja sekolah.
                </p>

                <div class="hero-buttons anim-up" style="--d: .55s">
                    <a href="#program" class="btn btn-dark btn-down">
                        Lihat program
                        <svg viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                    </a>
                    <a href="#" class="btn btn-outline btn-down">
                        Unduh profil perusahaan
                        <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
                    </a>
                </div>

                <ul class="hero-checks anim-up" style="--d: .7s">
                    <li><span class="check"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Menu dikurasi ahli gizi</li>
                    <li><span class="check"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Dapur mitra tersertifikasi</li>
                    <li><span class="check"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Bahan lokal segar</li>
                </ul>
            </div>

            <div class="hero-visual">
                <div class="hero-deco"></div>
                <div class="hero-image">
                                        <img src="{{ asset('images/hero-mbg.jpg') }}"
                         data-alt="https://loremflickr.com/900/1000/schoolchildren,lunch?lock=20"
                         onerror="imgFallback(this, 'Foto Hero')"
                         alt="Siswa sekolah dasar menikmati makan bergizi bersama">
                </div>
                <a href="#program" class="hero-arrow" aria-label="Lihat program">
                    <svg viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg>
                </a>
                <div class="hero-stat">
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                    </span>
                    <div>
                        <strong data-count="10000" data-suffix="+">10.000+</strong>
                        <small>porsi disiapkan setiap hari</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= ANGKA ================= -->
    <section class="stats">
        <div class="container stats-grid">
            <div class="stat-item reveal" style="--d: 0s"><strong data-count="25" data-suffix="+">25+</strong><span>Sekolah mitra</span></div>
            <div class="stat-item reveal" style="--d: .1s"><strong data-count="50">50</strong><span>Tim dapur &amp; distribusi</span></div>
            <div class="stat-item reveal" style="--d: .2s"><strong data-count="6">6</strong><span>Bagian operasional</span></div>
            <div class="stat-item reveal" style="--d: .3s"><strong data-count="100" data-suffix="%">100%</strong><span>Menu terstandar gizi</span></div>
        </div>
    </section>

        <!-- ================= PROGRAM ================= -->
    <section class="section" id="program">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Program</span>
                <h2>Gizi seimbang untuk mereka yang paling membutuhkan</h2>
                <p>Kami menyiapkan makanan bergizi setiap hari untuk tiga kelompok penerima manfaat.</p>
            </div>

            <div class="program-grid">
                <article class="program-card reveal" style="--d: 0s">
                    <img class="card-bg" loading="lazy"
                         src="https://loremflickr.com/800/1000/schoolchildren,lunch?lock=1"
                         onerror="imgFallback(this, 'Foto Anak Sekolah')" alt="Anak sekolah makan siang bersama">
                    <span class="program-tag">Penerima manfaat 01</span>
                    <div class="program-body">
                        <h3>Anak Sekolah</h3>
                        <p>Makan siang bergizi untuk siswa PAUD hingga SMA agar fokus belajar dan tumbuh optimal.</p>
                        <a href="#menu" class="link-arrow">Lihat menu <svg viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg></a>
                    </div>
                </article>

                <article class="program-card reveal" style="--d: .15s">
                    <img class="card-bg" loading="lazy"
                         src="https://loremflickr.com/800/1000/pregnant,mother?lock=2"
                         onerror="imgFallback(this, 'Foto Ibu Hamil')" alt="Ibu hamil">
                    <span class="program-tag">Penerima manfaat 02</span>
                    <div class="program-body">
                        <h3>Ibu Hamil &amp; Menyusui</h3>
                        <p>Asupan protein, zat besi, dan kalsium untuk mendukung kesehatan ibu dan bayi.</p>
                        <a href="#menu" class="link-arrow">Lihat menu <svg viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg></a>
                    </div>
                </article>

                <article class="program-card reveal" style="--d: .3s">
                    <img class="card-bg" loading="lazy"
                         src="https://loremflickr.com/800/1000/toddler,eating?lock=3"
                         onerror="imgFallback(this, 'Foto Balita')" alt="Balita sedang makan">
                    <span class="program-tag">Penerima manfaat 03</span>
                    <div class="program-body">
                        <h3>Balita</h3>
                        <p>Makanan bertekstur lembut dan kaya nutrisi untuk mencegah stunting sejak dini.</p>
                        <a href="#menu" class="link-arrow">Lihat menu <svg viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ================= MENU ================= -->
    <section class="section section-soft" id="menu">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Menu</span>
                <h2>Satu nampan, lima komponen gizi</h2>
                <p>Setiap porsi disusun ahli gizi agar memenuhi kebutuhan harian penerima manfaat.</p>
            </div>

            <div class="menu-grid">
                <div class="menu-item reveal" style="--d: 0s">
                    <div class="menu-photo"><img loading="lazy" src="https://loremflickr.com/500/500/rice,bowl?lock=4" onerror="imgFallback(this, 'Karbohidrat')" alt="Nasi"></div>
                    <h3>Karbohidrat</h3><p>Nasi, kentang, atau jagung sebagai sumber energi.</p>
                </div>
                <div class="menu-item reveal" style="--d: .1s">
                    <div class="menu-photo"><img loading="lazy" src="https://loremflickr.com/500/500/chicken,food?lock=5" onerror="imgFallback(this, 'Protein')" alt="Lauk ayam"></div>
                    <h3>Protein</h3><p>Ayam, ikan, telur, tahu, dan tempe.</p>
                </div>
                <div class="menu-item reveal" style="--d: .2s">
                    <div class="menu-photo"><img loading="lazy" src="https://loremflickr.com/500/500/vegetables?lock=6" onerror="imgFallback(this, 'Sayuran')" alt="Sayuran segar"></div>
                    <h3>Sayuran</h3><p>Sayur segar untuk vitamin dan serat.</p>
                </div>
                <div class="menu-item reveal" style="--d: .3s">
                    <div class="menu-photo"><img loading="lazy" src="https://loremflickr.com/500/500/fruit?lock=7" onerror="imgFallback(this, 'Buah')" alt="Buah-buahan"></div>
                    <h3>Buah</h3><p>Buah lokal musiman penambah daya tahan.</p>
                </div>
                <div class="menu-item reveal" style="--d: .4s">
                    <div class="menu-photo"><img loading="lazy" src="https://loremflickr.com/500/500/milk,glass?lock=8" onerror="imgFallback(this, 'Susu')" alt="Segelas susu"></div>
                    <h3>Susu</h3><p>Sumber kalsium untuk tulang dan gigi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CARA KERJA ================= -->
    <section class="section" id="cara-kerja">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Cara kerja</span>
                <h2>Dari dapur hingga meja sekolah</h2>
                <p>Setiap hari tim kami menjalankan alur yang sama agar makanan tetap aman dan tepat waktu.</p>
            </div>

            <div class="steps">
                <div class="step reveal" style="--d: 0s">
                    <div class="step-photo">
                        <img loading="lazy" src="https://loremflickr.com/600/400/vegetables,market?lock=9" onerror="imgFallback(this, 'Persiapan Bahan')" alt="Persiapan bahan makanan">
                        <span class="step-number">01</span>
                    </div>
                    <h3>Persiapan Bahan</h3>
                    <p>Bahan lokal diterima, diperiksa mutunya, lalu dicuci dan dipotong.</p>
                </div>
                <div class="step reveal" style="--d: .12s">
                    <div class="step-photo">
                        <img loading="lazy" src="https://loremflickr.com/600/400/cooking,kitchen?lock=10" onerror="imgFallback(this, 'Pengolahan')" alt="Juru masak memasak">
                        <span class="step-number">02</span>
                    </div>
                    <h3>Pengolahan</h3>
                    <p>Juru masak mengolah menu sesuai resep dan standar ahli gizi.</p>
                </div>
                <div class="step reveal" style="--d: .24s">
                    <div class="step-photo">
                        <img loading="lazy" src="https://loremflickr.com/600/400/food,tray?lock=11" onerror="imgFallback(this, 'Pemorsian')" alt="Makanan di nampan">
                        <span class="step-number">03</span>
                    </div>
                    <h3>Pemorsian</h3>
                    <p>Makanan ditakar per porsi dan dikemas dalam ompreng yang higienis.</p>
                </div>
                <div class="step reveal" style="--d: .36s">
                    <div class="step-photo">
                        <img loading="lazy" src="https://loremflickr.com/600/400/delivery,van?lock=12" onerror="imgFallback(this, 'Distribusi')" alt="Mobil pengantar makanan">
                        <span class="step-number">04</span>
                    </div>
                    <h3>Distribusi</h3>
                    <p>Tim distribusi mengantar makanan ke sekolah sebelum jam makan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= KONTAK / CTA ================= -->
    <section class="section section-cta" id="kontak">
        <div class="container">
            <div class="cta-box reveal">
                <img class="cta-bg" loading="lazy"
                     src="https://loremflickr.com/1400/700/kitchen,cooking?lock=13"
                     onerror="imgFallback(this, 'Foto Dapur')" alt="">
                <div class="cta-text">
                    <h2>Mari wujudkan generasi emas bersama</h2>
                    <p>Hubungi kami untuk informasi kemitraan sekolah, jadwal distribusi, atau kunjungan dapur.</p>
                </div>
                <div class="cta-contact">
                    <a href="mailto:halo@gizinusantara.id" class="contact-item">✉️ halo@gizinusantara.id</a>
                    <a href="#" class="contact-item">📞 (022) 1234 5678</a>
                    <span class="contact-item">📍 Bandung, Jawa Barat</span>
                    <a href="#" class="btn btn-yellow">
                        Hubungi kami
                        <svg viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        <div class="container footer-inner">
            <a href="#beranda" class="logo">
                <span class="logo-icon">
                    <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </span>
                Gizi Nusantara
            </a>
            <p>&copy; {{ date('Y') }} Kelompok 5 Teknik Informatika — proyek tugas Framework Laravel, bukan situs resmi pemerintah.</p>
        </div>
    </footer>

    <!-- ================= SCRIPT ANIMASI ================= -->
    <script>
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // 1. Navbar diberi bayangan saat halaman di-scroll
        const navbar = document.querySelector('.navbar');
        const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 10);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        // 2. Menu HP otomatis tertutup setelah link diklik
        const menuToggle = document.getElementById('menu-toggle');
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', () => menuToggle.checked = false);
        });

        // 3. Elemen .reveal muncul saat masuk layar
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // 4. Angka berhitung dari 0 saat terlihat
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = Number(el.dataset.count);
                const suffix = el.dataset.suffix || '';
                const duration = 1600;
                const start = performance.now();

                const tick = (now) => {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3); // melambat di akhir
                    el.textContent = Math.round(target * eased).toLocaleString('id-ID') + suffix;
                    if (progress < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
                countObserver.unobserve(el);
            });
        }, { threshold: 0.6 });

        if (!reduceMotion) {
            document.querySelectorAll('[data-count]').forEach(el => countObserver.observe(el));
        }
    </script>

</body>
</html>