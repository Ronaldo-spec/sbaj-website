<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1d2775">
    <meta name="description"
        content="Website demonstrasi budidaya dan pemasok kepiting. Konten bisnis akan dilengkapi setelah verifikasi klien.">
    <title>{{ $site['brand_name'] }} | Budidaya & Supplier Kepiting</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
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
            <a class="brand" href="#profil" aria-label="Kembali ke bagian atas">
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
                    style="--hero-image: url('{{ asset($slide['image']) }}'); --hero-position: {{ $slide['position'] }}; --hero-mobile-position: {{ $slide['mobile_position'] ?? $slide['position'] }}">
                    <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}"
                        @if ($loop->first) fetchpriority="high" @endif>
                    <div class="hero-shade" aria-hidden="true"></div>
                    @if (!empty($slide['title']) || !empty($slide['subtitle']))
                        <div class="hero-caption">
                            @if (!empty($slide['title']))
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
                <div>
                    <span class="eyebrow">Tentang Kami</span>
                    <h2>Berawal dari budidaya. Siap membangun kemitraan.</h2>
                </div>
                <div>
                    <p>Ini adalah contoh tampilan company profile untuk usaha budidaya dan penjualan kepiting. Profil
                        resmi, lokasi, serta deskripsi operasional akan diisi setelah memperoleh informasi dari klien.
                    </p>
                    <a class="text-link" href="#produk">Jelajahi produk <span aria-hidden="true">↗</span></a>
                </div>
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
                    <p>Foto sementara untuk menguji tampilan galeri. Bukan foto usaha klien.</p>
                </div>
                <div class="gallery-carousel" data-gallery-carousel>
                    <button type="button" class="gallery-side gallery-side-prev" data-gallery-prev
                        aria-label="Foto sebelumnya">‹</button>
                    <div class="gallery-viewport" data-gallery-viewport aria-label="Foto galeri usaha" tabindex="0">
                        @foreach ($site['gallery_images'] as $photo)
                            <figure class="reveal-item">
                                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] }}" loading="lazy">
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
                            target="_blank" rel="noopener noreferrer">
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
                <g class="wa-crab-body">
                    <g class="wa-crab-legs">
                        <path d="M29 55 L18 59 L13 67" />
                        <path d="M31 60 L22 66 L19 73" />
                        <path d="M35 64 L29 70 L28 76" />
                        <path d="M71 55 L82 59 L87 67" />
                        <path d="M69 60 L78 66 L81 73" />
                        <path d="M65 64 L71 70 L72 76" />
                    </g>
                    <g class="wa-crab-claw wa-crab-claw--left">
                        <path class="wa-crab-arm" d="M31 48 Q21 45 18 35" />
                        <path class="wa-crab-shell"
                            d="M18 36 C8 37 3 27 7 17 C9 22 13 24 17 22 L14 15 C21 13 27 22 24 31 C23 34 21 36 18 36Z" />
                    </g>
                    <g class="wa-crab-claw wa-crab-claw--right">
                        <path class="wa-crab-arm" d="M69 48 Q79 45 82 35" />
                        <path class="wa-crab-shell"
                            d="M82 36 C92 37 97 27 93 17 C91 22 87 24 83 22 L86 15 C79 13 73 22 76 31 C77 34 79 36 82 36Z" />
                    </g>
                    <path class="wa-crab-arm" d="M42 40 L40 27 M58 40 L60 27" />
                    <ellipse class="wa-crab-shell" cx="50" cy="53" rx="25" ry="17" />
                    <path class="wa-crab-belly" d="M28 57 C33 67 67 67 72 57 C66 63 34 63 28 57Z" />
                    <ellipse cx="44" cy="44" rx="9" ry="4" fill="#fff" opacity=".22" />
                    <g class="wa-crab-eye">
                        <circle cx="40" cy="25" r="6.5" fill="#fff" />
                        <circle cx="41" cy="26" r="3.3" fill="#1d2775" />
                        <circle cx="42.2" cy="24.6" r="1.1" fill="#fff" />
                    </g>
                    <g class="wa-crab-eye">
                        <circle cx="60" cy="25" r="6.5" fill="#fff" />
                        <circle cx="61" cy="26" r="3.3" fill="#1d2775" />
                        <circle cx="62.2" cy="24.6" r="1.1" fill="#fff" />
                    </g>
                    <ellipse cx="36" cy="55" rx="4" ry="2.4" fill="#ffb59a" opacity=".85" />
                    <ellipse cx="64" cy="55" rx="4" ry="2.4" fill="#ffb59a" opacity=".85" />
                    <path d="M45 55 Q50 60 55 55" fill="none" stroke="#1d2775" stroke-width="2"
                        stroke-linecap="round" />
                </g>
            </svg>
            <div class="wa-bubble">
                {{-- Tanpa nomor WhatsApp, <a> tanpa href tidak bisa diklik (mode demo). --}}
                <a class="wa-bubble-body"
                    @if ($waNumber) href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank"
                    rel="noopener noreferrer" @endif>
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
            rel="noopener noreferrer" aria-label="Hubungi melalui WhatsApp" title="Hubungi melalui WhatsApp">
            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
                <path
                    d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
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
