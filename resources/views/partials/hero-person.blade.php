{{-- Isi judul slide tokoh: nama, garis gelombang emas, lalu jabatan. Pembaca layar membacanya "Nama, Jabatan". --}}
<span class="hero-name">{{ $slide['title'] }}</span><span class="visually-hidden">, </span>
<svg class="hero-divider" viewBox="0 0 112 12" aria-hidden="true" focusable="false">
    <path d="M2 6q9-6 18 0t18 0t18 0t18 0t18 0t18 0" pathLength="100" />
</svg>
<span class="hero-role">{{ $slide['role'] }}</span>
