<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1d2775">
    <meta name="description"
        content="Website demonstrasi budidaya dan pemasok kepiting. Konten bisnis akan dilengkapi setelah verifikasi klien.">
    <title>{{ $site['brand_name'] }} | Budidaya & Supplier Kepiting</title>
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Keep skip navigation accessible but visually hidden, even before Vite CSS loads. --}}
    <style>
        .skip-link:not(:focus-visible) {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            clip-path: inset(50%);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#tentang">Lewati navigasi ke konten utama</a>
    <header class="site-header" id="site-header">
        <div class="nav-shell">
            {{-- Memuat ulang halaman utama tanpa #bagian di alamat, seperti refresh. --}}
            <a class="brand" href="{{ url('/') }}" aria-label="{{ $site['brand_name'] }}, muat ulang halaman utama">
                <img src="{{ asset('images/logo-384.webp') }}" alt="Logo SBAJ Farm" class="brand-logo" width="72"
                    height="72">
                <span class="brand-rule" aria-hidden="true"></span>
                <span class="brand-text">
                    <span class="brand-name">{{ $site['brand_name'] }}</span>
                    @if (!empty($site['brand_tagline']))
                        {{-- Inisial tiap kata diberi warna aksen agar kepanjangan SBAJ langsung terbaca. --}}
                        <span class="brand-tagline">
                            @foreach (explode(' ', $site['brand_tagline']) as $word)
                                <em>{{ mb_substr($word, 0, 1) }}</em>{{ mb_substr($word, 1) }}
                            @endforeach
                        </span>
                    @endif
                </span>
            </a>

            <nav class="desktop-nav" aria-label="Navigasi utama">
                @foreach ($site['navigation'] as $item)
                    <a href="#{{ $item['target'] }}">{{ $item['label'] }}</a>
                @endforeach
                <span class="nav-ink" aria-hidden="true"></span>
            </nav>

            <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Buka menu"
                aria-controls="mobile-nav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
        {{-- Gelombang berlapis; hanya terlihat saat header berubah solid setelah scroll. --}}
        <div class="header-waves" aria-hidden="true">
            <span class="header-wave-bob">
                <span class="header-wave header-wave--back"></span>
            </span>
            <span class="header-wave-bob header-wave-bob--late">
                <span class="header-wave header-wave--mid"></span>
            </span>
            <span class="header-wave header-wave--front"></span>
        </div>
        <nav class="mobile-nav" id="mobile-nav" aria-label="Navigasi mobile" hidden>
            @foreach ($site['navigation'] as $item)
                <a href="#{{ $item['target'] }}" style="--i: {{ $loop->index }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </header>

    @php
        $waNumber = preg_replace('/\D+/', '', $site['whatsapp_number'] ?? '');
        $waMessage = rawurlencode($site['whatsapp_message'] ?? 'Halo, saya ingin menghubungi usaha Anda.');
        // 6281234565749 -> +62 812-3456-5749, for display only.
        $waDisplay = preg_replace('/^62(\d{3})(\d{4})(\d+)$/', '+62 $1-$2-$3', $waNumber);
    @endphp

    <main>
        <section id="profil" class="hero" data-carousel aria-label="Galeri utama usaha">
            @foreach ($site['hero_slides'] as $slide)
                <article class="hero-slide {{ $loop->first ? 'is-active' : '' }}" data-slide
                    aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                    style="@if ($loop->first) --hero-image: url('{{ asset($slide['image']) }}'); @endif --hero-position: {{ $slide['position'] }}; --hero-mobile-position: {{ $slide['mobile_position'] ?? $slide['position'] }}; --hero-shift: {{ $slide['shift'] ?? 0 }}">
                    @if ($loop->first)
                        <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}" fetchpriority="high">
                    @else
                        {{-- Foto slide berikutnya baru diunduh setelah halaman selesai dimuat (lihat app.js). --}}
                        <img data-src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}">
                    @endif
                    <div class="hero-shade" aria-hidden="true"></div>
                    @if (!empty($slide['title']) || !empty($slide['subtitle']))
                        <div class="hero-caption">
                            @if (!empty($slide['title']) && !empty($slide['role']))
                                @if ($loop->first)
                                    <h1 class="hero-person">@include('partials.hero-person')</h1>
                                @else
                                    <h2 class="hero-person">@include('partials.hero-person')</h2>
                                @endif
                            @elseif (!empty($slide['title']))
                                @if ($loop->first)
                                    <h1>{{ $slide['title'] }}</h1>
                                @else
                                    <h2>{{ $slide['title'] }}</h2>
                                @endif
                            @endif
                            @if (!empty($slide['subtitle']))
                                <p>{{ $slide['subtitle'] }}</p>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach

            <div class="hero-pagination" role="group" aria-label="Pilih foto slideshow">
                @foreach ($site['hero_slides'] as $slide)
                    <button type="button" class="hero-dot {{ $loop->first ? 'is-active' : '' }}"
                        data-slide-to="{{ $loop->index }}"
                        aria-label="Tampilkan foto {{ $loop->iteration }} dari {{ count($site['hero_slides']) }}"
                        @if ($loop->first) aria-current="true" @endif></button>
                @endforeach
            </div>
            <a href="#tentang" class="scroll-hint" aria-label="Gulir ke informasi usaha">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </section>

        <section class="section section-intro" id="tentang">
            <div class="container intro-layout">
                <div class="intro-copy">
                    <span class="eyebrow">Tentang Kami</span>
                    <h2>Berawal dari budidaya. Siap membangun kemitraan.</h2>
                    <p>Ini adalah contoh tampilan company profile untuk usaha budidaya dan penjualan kepiting. Profil
                        resmi, lokasi, serta deskripsi operasional akan diisi setelah memperoleh informasi dari klien.
                    </p>
                    <a class="text-link" href="#produk">Jelajahi produk <span aria-hidden="true">↗</span></a>
                </div>
                <figure class="intro-photo reveal-item">
                    <img src="{{ asset('images/tim-sbaj-farm.webp') }}"
                        alt="Empat anggota tim {{ $site['brand_name'] }} memegang kepiting di depan boks styrofoam"
                        width="1200" height="900" loading="lazy">
                    <figcaption>Tim {{ $site['brand_name'] }}</figcaption>
                </figure>
            </div>
        </section>

        <section class="section section-light" id="produk">
            <div class="container">
                <span class="eyebrow">Pilihan Produk</span>
                <div class="section-heading reveal-item">
                    <h2>Katalog Produk</h2>
                    <p>Contoh kartu katalog. Nama, grade, ukuran, dan ketersediaan harus dikonfirmasi terlebih dahulu.
                    </p>
                </div>
                <div class="product-grid">
                    <article class="product-card reveal-item">
                        <img src="{{ asset('images/hero/hero-01.webp') }}" alt="Visual demonstrasi kepiting"
                            loading="lazy">
                        <div class="product-content"><span class="card-meta">PRODUK DEMO 01</span>
                            <h3>Kepiting — Contoh Produk</h3>
                            <p>Spesifikasi dan ukuran menyusul konfirmasi.</p><a href="#kontak" class="text-link">Tanya
                                produk ↗</a>
                        </div>
                    </article>
                    <article class="product-card reveal-item">
                        <img src="{{ asset('images/hero/hero-03.webp') }}" alt="Visual demonstrasi sortir kepiting"
                            loading="lazy">
                        <div class="product-content"><span class="card-meta">PRODUK DEMO 02</span>
                            <h3>Penawaran Pasokan</h3>
                            <p>MOQ dan wilayah distribusi akan dilengkapi.</p><a href="#kontak" class="text-link">Tanya
                                penawaran ↗</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-dark wave-top" id="budidaya" data-header-tone="foam">
            <div class="container story-layout reveal-item">
                <div>
                    <span class="eyebrow">Budidaya</span>
                    <h2>Cerita di balik sumber pasokan.</h2>
                    <p>Section ini nantinya menjelaskan proses budidaya aktual, pengelolaan kualitas, dan tahapan
                        operasional yang telah diverifikasi bersama klien.</p>
                </div>
                <img src="{{ asset('images/hero/hero-02.webp') }}" alt="Ilustrasi area pesisir" loading="lazy">
            </div>
        </section>

        <section class="section section-light wave-top" id="galeri">
            <div class="container">
                <span class="eyebrow">Dokumentasi</span>
                <div class="section-heading reveal-item">
                    <h2>Dokumentasi Kegiatan</h2>
                    <p>Sekilas aktivitas tim {{ $site['brand_name'] }} saat menangani kepiting.</p>
                </div>
                <div class="gallery-carousel" data-gallery-carousel>
                    <button type="button" class="gallery-side gallery-side-prev" data-gallery-prev
                        aria-label="Foto sebelumnya">‹</button>
                    <div class="gallery-viewport" data-gallery-viewport aria-label="Foto galeri usaha" tabindex="0">
                        @foreach ($site['gallery_images'] as $photo)
                            <figure class="reveal-item">
                                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] }}" loading="lazy"
                                    style="object-position: {{ $photo['position'] ?? '50% 50%' }}">
                                <figcaption>{{ $photo['caption'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                    <button type="button" class="gallery-side gallery-side-next" data-gallery-next
                        aria-label="Foto berikutnya">›</button>
                    <div class="gallery-pagination" data-gallery-pagination aria-label="Posisi galeri"></div>
                </div>
            </div>
        </section>

        <section class="section section-news wave-top" id="informasi">
            <div class="container news-layout reveal-item">
                <div><span class="eyebrow">Informasi</span>
                    <h2>Kabar & Pembaruan</h2>
                </div>
                <div class="news-placeholder"><span class="card-meta">COMING SOON</span>
                    <h3>Informasi usaha akan ditampilkan di sini.</h3>
                    <p>Untuk tahap pertama, belum ada berita yang diterbitkan.</p>
                </div>
            </div>
        </section>

        <section class="section section-contact wave-top" id="kontak" data-header-tone="foam">
            <div class="container contact-layout reveal-item">
                <div><span class="eyebrow">Kontak</span>
                    <h2>Mari membicarakan kebutuhan pasokan Anda.</h2>
                    <p>Informasi resmi kontak, lokasi, dan metode pemesanan akan diisi saat data klien tersedia.</p>
                </div>
                <div class="contact-panel">
                    <span class="contact-label">{{ $site['brand_name'] }}</span>
                    <dl class="contact-list">
                        <dt>Nomor WhatsApp</dt>
                        <dd>{{ $waNumber ? $waDisplay : 'Belum dikonfigurasi' }}</dd>
                        <dt>Alamat usaha</dt>
                        <dd>Menunggu data klien</dd>
                        <dt>Jam operasional</dt>
                        <dd>{{ ($site['business_hours'] ?? '') ?: 'Menunggu data klien' }}</dd>
                    </dl>
                    @if ($waNumber)
                        <a class="contact-cta" href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
                            target="_blank" rel="noopener noreferrer" data-wa-link>
                            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                            </svg>
                            Chat via WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </section>
    </main>

    {{-- Bubble ajakan + maskot kepiting (desain orisinal). Disembunyikan saat scroll dan di area hero. --}}
    @if (!empty($site['whatsapp_invite']['title']))
        <div class="wa-invite" id="wa-invite" hidden>
            <svg class="wa-crab" viewBox="0 0 100 80" aria-hidden="true" focusable="false">
                @include('partials.crab')
            </svg>
            <div class="wa-bubble">
                {{-- Tanpa nomor WhatsApp, <a> tanpa href tidak bisa diklik (mode demo). --}}
                <a class="wa-bubble-body"
                    @if ($waNumber) href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank"
                    rel="noopener noreferrer" data-wa-link @endif>
                    <strong>{{ $site['whatsapp_invite']['title'] }}</strong>
                    @if (!empty($site['whatsapp_invite']['text']))
                        <span>{{ $site['whatsapp_invite']['text'] }}</span>
                    @endif
                </a>
                <button type="button" class="wa-bubble-close" id="wa-invite-close"
                    aria-label="Tutup pesan ajakan">
                    <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </div>
    @endif
    @if ($waNumber)
        <a class="whatsapp-fab" href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank"
            rel="noopener noreferrer" aria-label="Hubungi melalui WhatsApp" title="Hubungi melalui WhatsApp"
            data-wa-link>
            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
                <path
                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>

        {{-- Konfirmasi sebelum membuka WhatsApp di tab baru. Tanpa JavaScript, tautan WhatsApp langsung terbuka. --}}
        <dialog class="wa-confirm" id="wa-confirm" aria-labelledby="wa-confirm-title"
            aria-describedby="wa-confirm-text">
            {{-- Latar dasar laut di belakang teks dan tombol: permukaan air di atas, pasir di bawah. --}}
            <div class="wa-confirm-sea" aria-hidden="true">
                <svg class="wa-confirm-surface" viewBox="0 0 360 24" preserveAspectRatio="xMidYMin slice"
                    focusable="false">
                    <g class="sea-surface">
                        <path fill="#f7f9fd"
                            d="M0 0 L0 16 q15 -6 30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 L420 0 Z" />
                        <path fill="none" stroke="#f2b85b" stroke-width="2"
                            d="M0 16 q15 -6 30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0 t30 0" />
                    </g>
                </svg>
                <span class="sea-bubble"></span>
                <span class="sea-bubble"></span>
                <span class="sea-bubble"></span>
                <svg class="wa-confirm-floor" viewBox="0 0 360 100" preserveAspectRatio="xMidYMax slice"
                    focusable="false">
                    <g class="seaweed seaweed--back" fill="#5aae9d">
                        <path d="M18 96 C8 70 30 52 16 18 C30 42 36 68 26 96 Z" />
                        <path d="M342 96 C352 72 332 54 344 26 C328 48 324 72 334 96 Z" />
                    </g>
                    <g class="seaweed seaweed--front" fill="#2f8a7d">
                        <path d="M30 98 C22 78 42 62 32 36 C44 56 48 78 38 98 Z" />
                        <path d="M328 98 C336 80 318 66 326 44 C314 62 312 80 320 98 Z" />
                    </g>
                    <path fill="#f3e4c6" d="M0 78 C70 70 130 76 190 76 S300 68 360 74 V100 H0 Z" />
                    <g fill="#e3cfa6">
                        <circle cx="70" cy="88" r="1.6" />
                        <circle cx="150" cy="93" r="1.3" />
                        <circle cx="205" cy="86" r="1.5" />
                        <circle cx="300" cy="94" r="1.4" />
                    </g>
                    <g transform="translate(262 76)">
                        <path fill="#f6c4a6" stroke="#e0957a" stroke-width="1.2"
                            d="M0 12 C-2 2 4 -6 12 -6 S26 2 24 12 Q12 16 0 12 Z" />
                        <path fill="none" stroke="#e0957a" stroke-width="1" stroke-linecap="round"
                            d="M12 13 V-5 M6 12.5 L4 -2 M18 12.5 L20 -2" />
                        <path fill="#f6c4a6" stroke="#e0957a" stroke-width="1.2" d="M8 12 h8 v3 h-8 Z" />
                    </g>
                </svg>
                <svg class="wa-confirm-crab wa-confirm-crab--walk" viewBox="0 0 100 80" focusable="false">
                    @include('partials.crab')
                </svg>
                <svg class="wa-confirm-crab wa-confirm-crab--wave" viewBox="0 0 100 80" focusable="false">
                    @include('partials.crab')
                </svg>
            </div>
            <div class="wa-confirm-body">
                <h2 id="wa-confirm-title">Lanjut ke WhatsApp?</h2>
                <p id="wa-confirm-text">Anda akan diarahkan membuka link WhatsApp untuk terhubung dengan tim
                    {{ $site['brand_name'] }}.</p>
                <div class="wa-confirm-actions">
                    <button type="button" class="wa-confirm-no" data-wa-confirm-no>Tidak</button>
                    <a class="wa-confirm-yes" href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
                        target="_blank" rel="noopener noreferrer" autofocus data-wa-confirm-yes>Ya, lanjutkan</a>
                </div>
            </div>
        </dialog>
    @else
        <span class="whatsapp-fab is-disabled" aria-label="WhatsApp belum dikonfigurasi"
            title="Isi nomor WhatsApp di config/website.php">
            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
                <path
                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
    @endif

    <footer class="footer">
        <div class="container">© {{ date('Y') }} {{ $site['brand_name'] }} · Website demonstrasi</div>
    </footer>
</body>

</html>
