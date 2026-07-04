<?php
session_start();
require_once 'config/database.php';

// SISTEM KEAMANAN: Tendang jika belum login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Cek apakah ada parameter 'id' berita yang dikirim dari URL
if (isset($_GET['id'])) {
    $id_berita = $_GET['id'];
    
    // Proses penghapusan berita dari database berdasarkan ID tersebut
    $stmt = $koneksi->prepare("DELETE FROM berita WHERE id_berita = :id");
    $stmt->bindParam(':id', $id_berita);
    $stmt->execute();
}

// Setelah selesai dihapus, paksa lempar kembali ke halaman dashboard
header("Location: admin.php");
exit;
?>