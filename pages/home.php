<?php
// 1. Ambil data Berita dari database (Urutkan dari yang terbaru)
$queryBerita = "SELECT berita.*, kategori_berita.nama_kategori 
                FROM berita 
                JOIN kategori_berita ON berita.id_kategori = kategori_berita.id_kategori 
                ORDER BY tanggal_publikasi DESC LIMIT 5";
$stmtBerita = $koneksi->prepare($queryBerita);
$stmtBerita->execute();
$dataBerita = $stmtBerita->fetchAll(PDO::FETCH_ASSOC);

// 2. Ambil Profil Desa (Untuk Banner Atas)
$queryProfil = "SELECT * FROM profil_desa WHERE id_profil = 1";
$stmtProfil = $koneksi->prepare($queryProfil);
$stmtProfil->execute();
$profil = $stmtProfil->fetch(PDO::FETCH_ASSOC);
?>

<!-- Hero Section (Banner Utama) -->
<header class="bg-dark text-white text-center py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1596404987178-57448834db95?auto=format&fit=crop&q=80') no-repeat center center; background-size: cover;">
    <div class="container my-5">
        <!-- Menampilkan Nama Desa dari Database -->
        <h1 class="display-4 fw-bold">Selamat Datang di Portal Resmi <?= htmlspecialchars($profil['nama_desa']) ?></h1>
        <p class="lead mb-4"><?= htmlspecialchars($profil['visi']) ?></p>
        <a href="index.php?page=profil" class="btn btn-success btn-lg">Jelajahi Profil Desa</a>
    </div>
</header>

<!-- Konten Utama (Grid System Desktop & Mobile) -->
<div class="container mt-5">
    <div class="row">
        <!-- Kolom Kiri: Berita/Pengumuman -->
        <div class="col-md-8 mb-4">
            <h3 class="border-bottom pb-2 mb-3">Berita Terkini</h3>
            
            <?php if (count($dataBerita) > 0): ?>
                <?php foreach ($dataBerita as $berita): ?>
                
                <!-- Kartu Berita Dinamis -->
                <div class="card mb-3 shadow-sm">
                    <div class="row g-0">
                        <!-- Kolom Gambar -->
                        <div class="col-md-4">
                            <?php 
                                // Cek apakah berita punya gambar, jika tidak tampilkan gambar default
                                $gambar = !empty($berita['gambar_cover']) ? 'assets/img/'.$berita['gambar_cover'] : 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&q=60';
                            ?>
                            <img src="<?= $gambar ?>" class="img-fluid rounded-start h-100 object-fit-cover" alt="<?= htmlspecialchars($berita['judul']) ?>">
                        </div>
                        
                        <!-- Kolom Teks -->
                        <div class="col-md-8">
                            <div class="card-body">
                                <!-- Kategori Label -->
                                <span class="badge bg-success mb-2"><?= htmlspecialchars($berita['nama_kategori']) ?></span>
                                
                                <h5 class="card-title"><?= htmlspecialchars($berita['judul']) ?></h5>
                                <p class="card-text text-muted small">
                                    <i class="bi bi-calendar3"></i> 
                                    <!-- Format Tanggal menjadi format Indonesia (Contoh: 04 Jul 2026) -->
                                    <?= date('d M Y', strtotime($berita['tanggal_publikasi'])) ?>
                                </p>
                                
                                <!-- Menampilkan cuplikan isi berita (Maksimal 100 karakter) -->
                                <p class="card-text">
                                    <?= substr(htmlspecialchars($berita['isi']), 0, 100) ?>...
                                </p>
                                
                                <a href="index.php?page=detail_berita&slug=<?= $berita['slug'] ?>" class="btn btn-outline-success btn-sm">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>
            <?php else: ?>
                <!-- Pesan jika belum ada berita -->
                <div class="alert alert-info">Belum ada berita yang dipublikasikan.</div>
            <?php endif; ?>

        </div>

        <!-- Kolom Kanan: Sidebar Informasi -->
        <div class="col-md-4">
            <!-- Sidebar belum diubah menjadi dinamis, kita lakukan di tahap selanjutnya -->
            <?php include 'templates/sidebar.php'; ?>
        </div>
    </div>
</div>