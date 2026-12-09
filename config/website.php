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

    // Foto dokumentasi asli SBAJ Farm. Kartu galeri berbentuk persegi; 'position' menentukan bagian
    // foto yang tetap terlihat (horizontal vertikal), misalnya '50% 20%' = bagian atas foto.
    // Keterangan (caption) masih draf: sesuaikan dengan kegiatan yang sebenarnya.
    'gallery_images' => [
        ['image' => 'images/gallery/pemeriksaan-kepiting.webp', 'alt' => 'Tim SBAJ Farm memeriksa kepiting yang sudah diikat', 'caption' => 'Pemeriksaan kepiting', 'position' => '50% 15%'],
        ['image' => 'images/gallery/pembersihan-kepiting.webp', 'alt' => 'Anggota tim membilas kepiting dengan air mengalir di atas bak biru', 'caption' => 'Pembersihan kepiting dengan air mengalir', 'position' => '50% 30%'],
        ['image' => 'images/gallery/kepiting-terikat-1.webp', 'alt' => 'Kepiting yang sudah diikat tali biru di dalam boks styrofoam', 'caption' => 'Kepiting yang sudah diikat', 'position' => '50% 50%'],
        ['image' => 'images/gallery/rak-kotak-kepiting.webp', 'alt' => 'Anggota tim mengambil kepiting dari rak kotak bernomor', 'caption' => 'Pengecekan kepiting di rak kotak', 'position' => '50% 60%'],
        ['image' => 'images/gallery/penanganan-di-boks.webp', 'alt' => 'Tiga anggota tim menangani kepiting di dalam boks styrofoam', 'caption' => 'Penanganan kepiting di boks styrofoam', 'position' => '50% 80%'],
        ['image' => 'images/gallery/kepiting-terikat-2.webp', 'alt' => 'Kepiting terikat tali warna-warni di dalam boks styrofoam', 'caption' => 'Kepiting dalam boks', 'position' => '50% 50%'],
        ['image' => 'images/gallery/penyortiran-kepiting.webp', 'alt' => 'Tim SBAJ Farm memilah kepiting di atas boks styrofoam', 'caption' => 'Penyortiran kepiting', 'position' => '50% 40%'],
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
