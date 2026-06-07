<?php
// Wajib ditaruh paling atas buat memulai sesi sistem
session_start();

// Kalau udah login, langsung tendang sesuai role!
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = '';

// Proses validasi saat tombol submit ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kredensial statis
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_role'] = 'admin';
        header("Location: admin.php");
        exit;
    } elseif ($username === "member" && $password === "member123") {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_role'] = 'member';
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SulutTour</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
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
        <h2>🔒 Login Access</h2>
        <p style="margin-bottom: 25px; color: var(--text-muted);">Masukkan kredensial Anda untuk mengakses SulutTour.</p>
        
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
            <button type="submit" class="btn-submit">Login</button>
        </form>
    </div>
</body>
</html>