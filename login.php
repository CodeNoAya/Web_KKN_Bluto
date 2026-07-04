<?php
// Memulai sesi untuk menyimpan status login
session_start();
require_once 'config/database.php';

// Jika admin sudah login sebelumnya, langsung lempar ke halaman dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

$error = '';

// Jika tombol 'Masuk' ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Cek ke database (tabel admin)
    $stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = :username AND password = :password LIMIT 1");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
    
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika cocok, buat tiket masuk (session)
    if ($admin) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['nama_admin'] = $admin['nama_lengkap'];
        
        // Arahkan ke halaman admin
        header("Location: admin.php");
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Desa KKN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { max-width: 400px; width: 100%; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .login-header { background: linear-gradient(135deg, #198754 0%, #146c43 100%); color: white; padding: 30px 20px; text-align: center; }
    </style>
</head>
<body>

<div class="login-card bg-white">
    <div class="login-header">
        <h1 class="display-1 mb-2"><i class="bi bi-shield-lock-fill"></i></h1>
        <h4 class="fw-bold mb-0">Panel Admin Desa</h4>
    </div>
    <div class="card-body p-4">
        
        <?php if($error): ?>
            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold text-muted small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold text-muted small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Masuk <i class="bi bi-box-arrow-in-right ms-1"></i></button>
        </form>
        
        <div class="text-center mt-4">
            <a href="index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke Website Warga</a>
        </div>
    </div>
</div>

</body>
</html>