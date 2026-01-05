<header>
    <nav>
        <div class="logo">
            <div class="logo-img">
                <img src="{{ asset('assets/logo_polines_blu_speed.png') }}" alt="Logo PPID Polines">
            </div>
        </div>

        <ul class="nav-links">
            <li><a href="#beranda">Beranda</a></li>
            <li class="has-dropdown">
                <a href="#profil">Profil</a>
                <ul class="dropdown">
                    <li><a href="#tugas">Tugas dan Fungsi</a></li>
                    <li><a href="#struktur">Struktur Organisasi</a></li>
                    <li><a href="#visi">Visi dan Misi</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </li>
            <li><a href="#formulir">Formulir</a></li>
            <li class="has-dropdown">
                <a href="#informasi">Informasi Publik</a>
                <ul class="dropdown">
                    <li><a href="#informasi-berkala">Informasi Berkala</a></li>
                    <li><a href="#informasi-serta-merta">Informasi Serta Merta</a></li>
                    <li><a href="#informasi-setiap-saat">Informasi Setiap Saat</a></li>
                    <li><a href="#informasi-dikecualikan">Informasi Dikecualikan</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#layanan">Layanan</a>
                <ul class="dropdown">
                    <li><a href="#prosedur">Prosedur Permohonan</a></li>
                    <li><a href="#keberatan">Prosedur Keberatan</a></li>
                    <li><a href="#biaya">Biaya Layanan</a></li>
                    <li><a href="#jadwal">Jadwal Layanan</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#publikasi">Publikasi</a>
                <ul class="dropdown">
                    <li><a href="#berita">Berita PPID</a></li>
                    <li><a href="#pengumuman">Pengumuman</a></li>
                    <li><a href="#laporan">Laporan Tahunan</a></li>
                    <li><a href="#regulasi">Regulasi</a></li>
                </ul>
            </li>
        </ul>

        {{-- Search --}}
        <div class="search-container">
            <div class="search-icon-wrap">
                <button class="search-button" aria-label="Buka pencarian" style="background: none; border: none; cursor: pointer; padding: 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </div>
            <div class="search-box-container">
                <input type="search" class="search-box" placeholder="Cari Informasi..." aria-label="Cari di website">
            </div>
        </div>
    </nav>

    {{-- Aksesibilitas Menggantung di Bawah Header --}}
        <div class="accessibility-floating">
            <button class="access-btn" aria-label="Menu Aksesibilitas">
                <img src="{{ asset('assets/accessibility-logo.png') }}" alt="Aksesibilitas" class="access-icon">
            </button>
            <div class="access-dropdown">
                <button id="increase-font">🔎 Perbesar Teks</button>
                <button id="decrease-font">🔍 Perkecil Teks</button>
                <button id="toggle-contrast">🌗 Mode Kontras Tinggi</button>
            </div>
        </div>
</header>