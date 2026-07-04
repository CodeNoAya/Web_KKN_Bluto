<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Desa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Padding bawah agar konten tidak tertutup Bottom Nav di HP */
        @media (max-width: 991.98px) { body { padding-bottom: 75px; } }
        /* Efek ditekan untuk tombol bawah */
        .bottom-nav-link { transition: transform 0.1s ease-in-out; }
        .bottom-nav-link:active { transform: scale(0.9); }
    </style>
</head>
<body class="bg-light">

<!-- 1. NAVBAR ATAS (Desktop) & HAMBURGER (Mobile) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="index.php?page=home">
            <i class="bi bi-house-door-fill me-2"></i>Desa KKN Kita
        </a>
        
        <!-- Tombol Hamburger Tampil di HP -->
        <!-- Kali ini menggunakan ikon 3 garis putih standar bawaan Bootstrap -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuTambahanHP">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Daftar Menu -->
        <div class="collapse navbar-collapse" id="menuTambahanHP">
            <ul class="navbar-nav ms-auto">
                <!-- Menu Utama: Hanya tampil di Desktop -->
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'home') ? 'active fw-bold' : ''; ?>" href="index.php?page=home">Beranda</a></li>
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'profil') ? 'active fw-bold' : ''; ?>" href="index.php?page=profil">Profil Desa</a></li>
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'berita') ? 'active fw-bold' : ''; ?>" href="index.php?page=berita">Berita</a></li>
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'layanan') ? 'active fw-bold text-warning' : 'text-white'; ?>" href="index.php?page=layanan">Layanan Publik</a></li>
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'dapur-lokal') ? 'active fw-bold text-warning' : 'text-white'; ?>" href="index.php?page=dapur-lokal">Dapur Lokal</a></li>
                
                <!-- MENU EKSTRA UNTUK HP (Muncul saat Hamburger ditekan) -->
                <!-- Karena Layanan & Dapur sudah di bawah, Galeri & Kontak pindah ke sini -->
                <li class="nav-item d-lg-none my-2"><hr class="dropdown-divider border-light opacity-50"></li>
                <li class="nav-item d-lg-none px-2 mb-1"><span class="text-white-50 small fw-bold">MENU LAINNYA</span></li>
                <li class="nav-item d-lg-none"><a class="nav-link <?= ($page == 'galeri') ? 'active fw-bold text-warning' : 'text-white'; ?>" href="index.php?page=galeri"><i class="bi bi-images me-2"></i>Galeri Foto</a></li>
                <li class="nav-item d-lg-none"><a class="nav-link <?= ($page == 'kontak') ? 'active fw-bold text-warning' : 'text-white'; ?>" href="index.php?page=kontak"><i class="bi bi-telephone-fill me-2"></i>Kontak & Lokasi</a></li>
                
                <!-- Galeri & Kontak versi Desktop -->
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'galeri') ? 'active fw-bold' : ''; ?>" href="index.php?page=galeri">Galeri</a></li>
                <li class="nav-item d-none d-lg-block"><a class="nav-link <?= ($page == 'kontak') ? 'active fw-bold' : ''; ?>" href="index.php?page=kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- 2. BOTTOM NAVIGATION BAR (Hanya Tampil di HP) -->
<!-- POSISI BARU: Layanan dan Dapur Lokal menggantikan Galeri dan Kontak -->
<nav class="navbar fixed-bottom bg-white border-top d-lg-none shadow-lg py-2 z-3">
    <div class="container-fluid px-1">
        <div class="d-flex justify-content-around w-100">
            <a href="index.php?page=home" class="text-decoration-none text-center bottom-nav-link w-100 <?= ($page == 'home') ? 'text-success' : 'text-secondary'; ?>">
                <i class="bi bi-house-door-fill fs-4 d-block mb-1"></i><span style="font-size: 11px; font-weight: 600;">Beranda</span>
            </a>
            <a href="index.php?page=profil" class="text-decoration-none text-center bottom-nav-link w-100 <?= ($page == 'profil') ? 'text-success' : 'text-secondary'; ?>">
                <i class="bi bi-info-circle-fill fs-4 d-block mb-1"></i><span style="font-size: 11px; font-weight: 600;">Profil</span>
            </a>
            <a href="index.php?page=berita" class="text-decoration-none text-center bottom-nav-link w-100 <?= ($page == 'berita') ? 'text-success' : 'text-secondary'; ?>">
                <i class="bi bi-newspaper fs-4 d-block mb-1"></i><span style="font-size: 11px; font-weight: 600;">Berita</span>
            </a>
            <!-- MENU BARU 1: Layanan Publik -->
            <a href="index.php?page=layanan" class="text-decoration-none text-center bottom-nav-link w-100 <?= ($page == 'layanan') ? 'text-success' : 'text-secondary'; ?>">
                <i class="bi bi-file-earmark-text-fill fs-4 d-block mb-1"></i><span style="font-size: 11px; font-weight: 600;">Layanan</span>
            </a>
            <!-- MENU BARU 2: Dapur Lokal -->
            <a href="index.php?page=dapur-lokal" class="text-decoration-none text-center bottom-nav-link w-100 <?= ($page == 'dapur-lokal') ? 'text-success' : 'text-secondary'; ?>">
                <i class="bi bi-shop fs-4 d-block mb-1"></i><span style="font-size: 11px; font-weight: 600;">Dapur</span>
            </a>
        </div>
    </div>
</nav>