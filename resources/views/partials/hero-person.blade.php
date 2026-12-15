{{-- Isi judul slide tokoh: nama, garis gelombang emas, lalu jabatan. Pembaca layar membacanya "Nama, Jabatan".
     Atribut width/height/fill/stroke di SVG adalah cadangan agar garis tetap kecil bila CSS belum termuat. --}}
<span class="hero-name">{{ $slide['title'] }}</span><span class="visually-hidden">, </span>
<svg class="hero-divider" width="112" height="12" viewBox="0 0 112 12" aria-hidden="true" focusable="false">
    <path d="M2 6q9-6 18 0t18 0t18 0t18 0t18 0t18 0" fill="none" stroke="#f2b85b" stroke-width="2.4"
        stroke-linecap="round" pathLength="100" />
</svg>
<span class="hero-role">{{ $slide['role'] }}</span>
