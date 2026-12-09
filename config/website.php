<?php

return [
    'brand_name' => 'SBAJ FARM', // Ganti setelah brand klien diberikan.
    // Kepanjangan SBAJ, sesuai teks pada logo. Kosongkan untuk menyembunyikan.
    'brand_tagline' => 'Sinergi Bapak Anak Jaya',
    'whatsapp_number' => '6281234565749', // Format internasional: 628xxxxxxxxxx, tanpa + dan tanpa 0 di depan.
    'whatsapp_message' => 'Halo, saya melihat website Anda dan ingin bertanya mengenai pasokan kepiting.',

    // Ditampilkan di bagian Kontak. Kosongkan untuk menampilkan "Menunggu data klien".
    'business_hours' => 'Senin – Minggu, 09.00–17.00 WIB',

    // Bubble ajakan di samping tombol WhatsApp. Kosongkan 'title' untuk mematikan bubble.
    'whatsapp_invite' => [
        'title' => 'Yuk, hubungi kami!',
        'text' => 'Tanya soal pasokan kepiting, gratis kok.',
    ],

    'navigation' => [
        ['label' => 'Profil', 'target' => 'profil'],
        ['label' => 'Produk', 'target' => 'produk'],
        ['label' => 'Budidaya', 'target' => 'budidaya'],
        ['label' => 'Galeri', 'target' => 'galeri'],
        ['label' => 'Informasi', 'target' => 'informasi'],
        ['label' => 'Kontak', 'target' => 'kontak'],
    ],

    // Foto demonstrasi sementara; bukan dokumentasi usaha klien.
    'gallery_images' => [
        ['image' => 'images/hero/hero-01.webp', 'alt' => 'Ilustrasi kepiting', 'caption' => 'Visual demonstrasi kepiting'],
        ['image' => 'images/hero/hero-02.webp', 'alt' => 'Ilustrasi area pesisir', 'caption' => 'Visual demonstrasi lingkungan budidaya'],
        ['image' => 'images/hero/hero-03.webp', 'alt' => 'Ilustrasi penanganan kepiting', 'caption' => 'Visual demonstrasi penanganan hasil'],
        // Tambahan sementara untuk stress-test carousel >3 item; menggunakan foto demo yang sudah tersedia.
        ['image' => 'images/hero/hero-01.webp', 'alt' => 'Foto demonstrasi kepiting, pengujian galeri keempat', 'caption' => 'DEMO 04 — Kepiting hidup'],
        ['image' => 'images/hero/hero-03.webp', 'alt' => 'Foto demonstrasi sortir kepiting, pengujian galeri kelima', 'caption' => 'DEMO 05 — Proses sortir'],
        ['image' => 'images/hero/hero-02.webp', 'alt' => 'Foto demonstrasi lingkungan budidaya, pengujian galeri keenam', 'caption' => 'DEMO 06 — Persiapan pasokan'],
    ],

    'hero_slides' => [
        [
            'image' => 'images/hero/hero-01.webp',
            'alt' => 'Ilustrasi fotografis kepiting di area budidaya',
            'title' => 'Mengenal Budidaya Kepiting',
            'subtitle' => 'Visual demonstrasi — bukan foto usaha klien',
            'position' => 'center 51%',
        ],
        [
            'image' => 'images/hero/hero-02.webp',
            'alt' => 'Ilustrasi area tambak dan perairan pesisir',
            'title' => 'Lingkungan Perairan Pesisir',
            'subtitle' => 'Dokumentasi asli lokasi akan ditambahkan nanti',
            'position' => 'center center',
        ],
        [
            'image' => 'images/hero/hero-03.webp',
            'alt' => 'Ilustrasi proses penanganan dan sortir kepiting',
            'title' => 'Penanganan Hasil Budidaya',
            'subtitle' => 'Contoh caption dengan animasi fade-up',
            'position' => 'center center',
        ],
    ],
];
