<?php
session_start();
require_once 'config/database.php';

// SISTEM KEAMANAN: Cek apakah user punya tiket login (session)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Jika tidak ada tiket, tendang kembali ke halaman login
    header("Location: login.php");
    exit;
}

// Ambil jumlah total berita dari database untuk statistik
$stmtBerita = $koneksi->query("SELECT COUNT(*) FROM berita");
$totalBerita = $stmtBerita->fetchColumn();

// Ambil maksimal 5 berita terbaru untuk ditampilkan di tabel
$stmtTerbaru = $koneksi->query("SELECT * FROM berita ORDER BY tanggal_publikasi DESC LIMIT 5");
$beritaTerbaru = $stmtTerbaru->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Desa KKN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    
    <!-- Navbar Khusus Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="admin.php">
                <i class="bi bi-shield-lock-fill text-success me-2"></i>Panel Admin Desa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navAdmin">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="admin.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-newspaper me-1"></i> Kelola Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-building me-1"></i> Profil Desa</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white-50 me-3 small">
                        Halo, <strong class="text-white"><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong>!
                    </span>
                    <!-- Tombol Keluar mengarah ke logout.php -->
                    <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Keluar</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold">Dashboard</h2>
                <p class="text-muted">Selamat datang di pusat kendali Website Desa. Anda login sebagai Admin.</p>
            </div>
        </div>

        <!-- Kartu Statistik -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-white-50 fw-bold text-uppercase"><i class="bi bi-newspaper me-2"></i>Total Berita</h6>
                        <h1 class="display-4 fw-bold mb-0"><?= $totalBerita ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-white-50 fw-bold text-uppercase"><i class="bi bi-eye me-2"></i>Pengunjung Web</h6>
                        <h1 class="display-4 fw-bold mb-0">128</h1>
                        <small class="text-white-50">*Data simulasi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-warning text-dark border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-dark-50 fw-bold text-uppercase"><i class="bi bi-file-earmark-text me-2"></i>Pengajuan Surat</h6>
                        <h1 class="display-4 fw-bold mb-0">5</h1>
                        <small class="text-dark-50">*Menunggu proses</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Berita Terbaru -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center pt-3 pb-2">
                <span><i class="bi bi-clock-history me-2"></i>Berita Terakhir Dibuat</span>
                <a href="tambah_berita.php" class="btn btn-success btn-sm"><i class="bi bi-plus-lg me-1"></i> Tulis Berita Baru</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Judul Berita</th>
                                <th>Tanggal Dibuat</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($beritaTerbaru) > 0): ?>
                                <?php foreach($beritaTerbaru as $b): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><?= htmlspecialchars($b['judul']) ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($b['tanggal_publikasi'])) ?> WIB</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Edit</button>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada berita yang dipublikasikan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>