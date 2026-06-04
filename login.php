<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

spl_autoload_register(function ($className) {
    $className = str_replace("\\", DIRECTORY_SEPARATOR, $className);
    $file = 'src/' . $className . '.php';
    if (file_exists($file)) { require_once $file; }
});

use App\Database\Database;
$pesan_error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new Database();
    $koneksi = $db->getConnection();

    $query = "SELECT * FROM users WHERE username = :username AND password = :password";
    $stmt = $koneksi->prepare($query);
    $stmt->execute([':username' => $username, ':password' => $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php"); exit();
    } else {
        $pesan_error = "ACCESS DENIED: Kredensial akun tidak terverifikasi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GATEWAY — NAZA SNEAKER STUDIO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; background-color: #09090b; color: #fafafa; display: flex; height: 100vh; overflow: hidden; letter-spacing: -0.3px; }
        .container { display: flex; width: 100%; height: 100%; }
        
        /* Left Side: Dark Streetwear Atmospheric Hero */
        .left-side { flex: 1.3; background: linear-gradient(135deg, rgba(9,9,11,0.98) 20%, rgba(20,20,23,0.85) 100%), url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center; display: flex; flex-direction: column; justify-content: space-between; padding: 60px; position: relative; border-right: 1px solid #1e1e24; }
        .logo { font-size: 24px; font-weight: 800; letter-spacing: -1px; text-transform: uppercase; } .logo span { color: #facc15; }
        .hero-text h1 { font-size: 48px; font-weight: 800; text-transform: uppercase; line-height: 1.1; letter-spacing: -2px; margin-bottom: 20px; }
        .hero-text h1 span { color: #facc15; }
        .hero-text p { color: #71717a; max-width: 460px; font-size: 15px; line-height: 1.6; font-weight: 500; }
        .footer-tag { font-size: 11px; color: #3f3f46; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

        /* Right Side: Ultra Clean Tactical Login Form */
        .right-side { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px; background-color: #0c0c0e; }
        .form-box { width: 100%; max-width: 360px; }
        .form-box h2 { font-size: 32px; font-weight: 800; margin-bottom: 6px; letter-spacing: -1px; text-transform: uppercase; }
        .form-box p { color: #71717a; font-size: 14px; margin-bottom: 40px; font-weight: 500; }
        
        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; margin-bottom: 10px; font-size: 11px; font-weight: 700; color: #a1a1aa; text-transform: uppercase; letter-spacing: 1px; }
        .form-group input { width: 100%; padding: 14px 18px; box-sizing: border-box; background: #141417; border: 1px solid #27272a; border-radius: 0px; font-size: 14px; color: white; font-family: inherit; transition: all 0.2s; }
        .form-group input:focus { outline: none; border-color: #facc15; background: #18181b; }
        
        /* Tactical Sharp Button */
        .btn-login { width: 100%; background: #fafafa; color: #09090b; padding: 16px; border: none; border-radius: 0px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; font-family: inherit; margin-top: 10px; transition: all 0.2s; }
        .btn-login:hover { background: #facc15; color: #09090b; }
        
        /* Error Box Alert */
        .error { background: rgba(244,63,94,0.1); border: 1px solid #f43f5e; padding: 14px; border-radius: 4px; color: #f43f5e; font-size: 13px; font-weight: 600; margin-bottom: 30px; letter-spacing: -0.1px; }
    </style>
</head>
<body>

<div class="container">
    <div class="left-side">
        <div class="logo">Naza<span>Studio.</span></div>
        <div class="hero-text">
            <h1>AUTHENTICITY<br>WIRED <span>INSIDE.</span></h1>
            <p>Gerbang enkripsi digital terpadu untuk pengelolaan katalog produk, manajemen kontrol inventaris gudang, dan pemrosesan pesanan pelanggan.</p>
        </div>
        <div class="footer-tag">© 2026 NAZA SNEAKER STUDIO // ALL RIGHTS RESERVED</div>
    </div>
    <div class="right-side">
        <div class="form-box">
            <h2>SIGN IN</h2>
            <p>Masukkan kunci akses otentikasi akun Anda.</p>
            
            <?php if ($pesan_error != ""): ?>
                <div class="error">⚠️ <?= $pesan_error; ?></div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label>Kunci Pengguna / Username</label>
                    <input type="text" name="username" required placeholder="admin_naza / customer_kamu" autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Kata Sandi / Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" name="login" class="btn-login">Verify Gateway</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>