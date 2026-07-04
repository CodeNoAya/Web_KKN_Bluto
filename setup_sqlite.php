<?php
require_once 'config/database.php';

$query = "
CREATE TABLE IF NOT EXISTS admin (
    id_admin INTEGER PRIMARY KEY AUTOINCREMENT, 
    username TEXT, 
    password TEXT, 
    nama_lengkap TEXT
);

CREATE TABLE IF NOT EXISTS profil_desa (
    id_profil INTEGER PRIMARY KEY DEFAULT 1, 
    nama_desa TEXT, 
    kepala_desa TEXT, 
    foto_kades TEXT, 
    visi TEXT
);

CREATE TABLE IF NOT EXISTS kategori_berita (
    id_kategori INTEGER PRIMARY KEY AUTOINCREMENT, 
    nama_kategori TEXT
);

CREATE TABLE IF NOT EXISTS berita (
    id_berita INTEGER PRIMARY KEY AUTOINCREMENT, 
    id_kategori INTEGER, 
    judul TEXT, 
    slug TEXT, 
    isi TEXT, 
    gambar_cover TEXT, 
    tanggal_publikasi DATETIME DEFAULT CURRENT_TIMESTAMP, 
    id_admin INTEGER
);

INSERT OR IGNORE INTO admin (id_admin, username, password, nama_lengkap) 
VALUES (1, 'admin', 'rahasia123', 'Admin KKN UTM 42');

INSERT OR IGNORE INTO profil_desa (id_profil, nama_desa, kepala_desa, visi) 
VALUES (1, 'Desa Bluto', 'Bapak Kepala Desa', 'Mewujudkan Desa Bluto yang Maju dan Sejahtera.');

INSERT OR IGNORE INTO kategori_berita (id_kategori, nama_kategori) 
VALUES (1, 'Pengumuman'), (2, 'Kegiatan KKN');

INSERT OR IGNORE INTO berita (id_kategori, judul, slug, isi, id_admin) 
VALUES (2, 'Kerja Bakti KKN UTM', 'kerja-bakti-kkn-utm', 'Kegiatan pembersihan balai desa.', 1);
";

try {
    $koneksi->exec($query);
    echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h1 style='color: green;'>SUKSES!</h1>";
    echo "<p>Database SQLite beserta tabelnya berhasil dibuat.</p>";
    echo "<a href='index.php' style='padding: 10px 20px; background-color: #198754; color: white; text-decoration: none; border-radius: 5px;'>Kembali ke Beranda</a>";
    echo "</div>";
} catch (PDOException $e) {
    echo "Gagal: " . $e->getMessage();
}
?>