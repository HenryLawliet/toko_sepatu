<?php
session_start();
spl_autoload_register(function ($className) {
    $className = str_replace("\\", DIRECTORY_SEPARATOR, $className);
    $file = 'src/' . $className . '.php';
    if (file_exists($file)) { require_once $file; }
});

use App\Database\Database;

$db = new Database();
$koneksi = $db->getConnection();

if (!$koneksi) {
    die("<h1 style='color:red;'>Koneksi gagal! Periksa file src/App/Database/Database.php kamu.</h1>");
}

try {
    // 1. Bersihkan semua data lama sampai akar-akarnya
    $koneksi->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $koneksi->exec("DELETE FROM pesanan;");
    $koneksi->exec("DELETE FROM sepatu_sport;");
    $koneksi->exec("DELETE FROM sepatu_casual;");
    $koneksi->exec("DELETE FROM sepatu;");
    $koneksi->exec("ALTER TABLE sepatu AUTO_INCREMENT = 1;");
    $koneksi->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // 2. Suntik Data Sepatu Sport
    $sports = [
        ['Nike', 'Air Jordan 1 High OG', 2700000, 12, 'Basketball', 'Air Cushion Technology'],
        ['Adidas', 'Ultraboost 22 Grey', 2500000, 8, 'Premium Running', 'Adidas Boost Foam'],
        ['Nike', 'ZoomX Vaporfly Next%', 3400000, 5, 'Premium Running', 'ZoomX Carbon Plate'],
        ['Nike', 'LeBron 20 Trinity', 2900000, 7, 'Basketball', 'Max Air & Zoom Straw'],
        ['Adidas', 'Pureboost 23 Triple Black', 1800000, 15, 'Gym & Training', 'Lightweight Boost']
    ];

    foreach ($sports as $s) {
        $stmt = $koneksi->prepare("INSERT INTO sepatu (merk, nama_model, harga, stok, tipe_sepatu) VALUES (?, ?, ?, ?, 'sport')");
        $stmt->execute([$s[0], $s[1], $s[2], $s[3]]);
        $id = $koneksi->lastInsertId();

        $stmt2 = $koneksi->prepare("INSERT INTO sepatu_sport (id_sepatu, jenis_olahraga, teknologi_sol) VALUES (?, ?, ?)");
        $stmt2->execute([$id, $s[4], $s[5]]);
    }

    // 3. Suntik Data Sepatu Casual
    $casuals = [
        ['Adidas', 'Originals Samba Og Black', 2200000, 20, 'Genuine Leather & Suede', 1],
        ['Nike', 'Air Force 1 All White', 1700000, 25, 'Genuine Leather', 1],
        ['Vans', 'Old Skool Core Black/White', 1100000, 30, 'Premium Canvas', 1],
        ['Converse', 'Chuck Taylor All Star 70s', 1000000, 18, 'Heavyweight Canvas', 1],
        ['Vans', 'Classic Slip-On Checkerboard', 1050000, 14, 'Canvas', 0]
    ];

    foreach ($casuals as $c) {
        $stmt = $koneksi->prepare("INSERT INTO sepatu (merk, nama_model, harga, stok, tipe_sepatu) VALUES (?, ?, ?, ?, 'casual')");
        $stmt->execute([$c[0], $c[1], $c[2], $c[3]]);
        $id = $koneksi->lastInsertId();

        $stmt2 = $koneksi->prepare("INSERT INTO sepatu_casual (id_sepatu, bahan_utama, tipe_tali) VALUES (?, ?, ?)");
        $stmt2->execute([$id, $c[4], $c[5]]);
    }

    // 4. Pastikan user admin bernama admin_naza
    $koneksi->exec("UPDATE users SET username = 'admin_naza' WHERE id = 1;");

    echo "<div style='font-family:sans-serif; text-align:center; padding-top:50px;'>";
    echo "<h1 style='color:#059669;'>🔥 BOOM! 10 Produk Sukses Disuntikkan Langsung via PHP!</h1>";
    echo "<p>Sekarang sistem database kamu sudah sinkron sempurna.</p>";
    echo "<a href='index.php' style='display:inline-block; padding:12px 24px; background:#18181b; color:white; text-decoration:none; border-radius:8px; font-weight:600; margin-top:20px;'>Kembali ke Dashboard NazaStudio</a>";
    echo "</div>";

} catch (\Exception $e) {
    echo "<h1 style='color:red;'>Gagal menyuntikkan data:</h1> " . $e->getMessage();
}