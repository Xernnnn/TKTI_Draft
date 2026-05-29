<?php
// Wajib ditaruh paling atas buat memulai sesi sistem
session_start();

// Kalau admin udah login, ngapain bengong di sini? Langsung tendang ke dashboard!
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

$error = '';

// Proses validasi saat tombol submit ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kredensial statis (Username: admin, Password: admin123)
    $username_valid = "admin";
    $password_valid = "admin123";

    if ($username === $username_valid && $password === $password_valid) {
        // Berikan "kunci" ke dalam session
        $_SESSION['admin_logged_in'] = true;
        // Lempar ke halaman admin
        header("Location: admin.php");
        exit;
    } else {
        $error = "Mata lu kemana? Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SulutTour</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Nge-timpa style bawaan biar form loginnya ke tengah layar */
        body { justify-content: center; align-items: center; background: linear-gradient(135deg, var(--primary), #0f172a); }
        .login-box { background: white; padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); width: 100%; max-width: 400px; text-align: center; }
        .login-box h2 { color: var(--primary); margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-main); background: none; padding: 0; pointer-events: none;}
        .form-group input { width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; outline: none; transition: 0.2s; }
        .form-group input:focus { border-color: var(--primary-light); }
        .error-msg { color: #e74c3c; background: #fadbd8; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔒 Admin Access</h2>
        <p style="margin-bottom: 25px; color: var(--text-muted);">Masukkan kredensial untuk mengelola data destinasi wisata.</p>
        
        <?php if ($error): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username...">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password...">
            </div>
            <button type="submit" class="btn-submit">Login ke Dashboard</button>
        </form>
        <a href="index.php" style="display: block; margin-top: 20px; color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">&larr; Kembali ke Halaman Pengguna</a>
    </div>
</body>
</html>