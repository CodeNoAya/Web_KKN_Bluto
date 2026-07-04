<?php
session_start();
require_once 'config/database.php';

// SISTEM KEAMANAN: Tendang jika belum login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Jika tombol 'Publikasikan Berita' ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    // Membuat URL slug otomatis (contoh: "Kerja Bakti" menjadi "kerja-bakti")
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul))); 
    $id_kategori = $_POST['id_kategori'];
    $isi = $_POST['isi'];
    
    // Simpan ke database SQLite
    $query = "INSERT INTO berita (id_kategori, judul, slug, isi, id_admin) VALUES (:kategori, :judul, :slug, :isi, 1)";
    $stmt = $koneksi->prepare($query);
    $stmt->execute([
        ':kategori' => $id_kategori,
        ':judul' => $judul,
        ':slug' => $slug,
        ':isi' => $isi
    ]);

    // Setelah berhasil menyimpan, kembali ke dashboard
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Berita - Admin Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light pb-5">
    
    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container-fluid px-4">
            <span class="navbar-brand mb-0 h1"><i class="bi bi-pencil-square text-success me-2"></i>Tulis Berita Baru</span>
            <a href="admin.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left"></i> Batal / Kembali</a>
        </div>
    </nav>

    <div class="container" style="max-width: 800px;">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="tambah_berita.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul berita yang menarik" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="1">Pengumuman</option>
                            <option value="2">Kegiatan KKN</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Isi Berita</label>
                        <textarea name="isi" class="form-control" rows="10" placeholder="Ketik isi berita di sini..." required></textarea>
                        <div class="form-text">Gunakan tombol Enter untuk membuat paragraf baru.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold"><i class="bi bi-send me-2"></i>Publikasikan Berita</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>