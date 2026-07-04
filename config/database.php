<?php
// Database akan tersimpan sebagai file bernama 'web_desa.sqlite' di dalam folder config
$db_file = __DIR__ . '/web_desa.sqlite';

try {
    // Koneksi menggunakan PDO SQLite
    $koneksi = new PDO("sqlite:" . $db_file);
    
    // Mode error
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>