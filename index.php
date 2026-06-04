<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

spl_autoload_register(function ($className) {
    $className = str_replace("\\", DIRECTORY_SEPARATOR, $className);
    $file = 'src/' . $className . '.php';
    if (file_exists($file)) { require_once $file; }
});

use App\Database\Database;
use App\Controllers\SepatuController;

$db = new Database();
$koneksi = $db->getConnection();
$controller = new SepatuController($koneksi);

$role_user = $_SESSION['role'];
$id_user_aktif = $_SESSION['user_id'];

// Aksi Input Data Admin
if ($role_user == 'admin') {
    if (isset($_POST['add_sport'])) {
        $controller->tambahSepatuSport($_POST['merk'], $_POST['model'], $_POST['harga'], $_POST['stok'], $_POST['olahraga'], $_POST['sol']);
        header("Location: index.php?status=success"); exit();
    }
    if (isset($_POST['add_casual'])) {
        $controller->tambahSepatuCasual($_POST['merk'], $_POST['model'], $_POST['harga'], $_POST['stok'], $_POST['bahan'], $_POST['tali']);
        header("Location: index.php?status=success"); exit();
    }
    if (isset($_GET['del'])) {
        $controller->hapusSepatu($_GET['del']);
        header("Location: index.php?status=deleted"); exit();
    }
}

// Aksi Pembelian Customer
if ($role_user == 'customer' && isset($_GET['buy_id'])) {
    $controller->buatPesanan($id_user_aktif, $_GET['buy_id']);
    header("Location: index.php?status=ordered"); exit();
}

$kata_kunci = isset($_GET['search']) ? $_GET['search'] : null;
$kategori_aktif = isset($_GET['category']) ? $_GET['category'] : 'all';

$listSport = $controller->ambilSemuaSepatuSport($kata_kunci);
$listCasual = $controller->ambilSemuaSepatuCasual($kata_kunci);
$listPesanan = $controller->ambilSemuaPesanan();

$totalSport = count($listSport);
$totalCasual = count($listCasual);

function tentukanSubKategori($merk, $model) {
    $nama = strtolower($merk . ' ' . $model);
    if (strpos($nama, 'jordan') !== false || strpos($nama, 'basketball') !== false) return ['slug' => 'basketball', 'label' => 'Performance Basketball'];
    if (strpos($nama, 'running') !== false || strpos($nama, 'boost') !== false) return ['slug' => 'running', 'label' => 'Premium Running'];
    return ['slug' => 'casual', 'label' => 'Streetwear Casual'];
}

function dapatkanFotoSepatu($merk, $model) {
    $nama_lc = strtolower($merk . ' ' . $model);
    if (strpos($nama_lc, 'jordan') !== false || strpos($nama_lc, 'nike') !== false) return "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80";
    if (strpos($nama_lc, 'adidas') !== false) return "https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=600&q=80";
    return "https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=600&q=80";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAZA SNEAKER STUDIO — VAULT</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* LUXURY RETRO-FUTURE STREETWEAR THEME */
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #09090b; margin: 0; color: #fafafa; letter-spacing: -0.3px; }
        
        /* Glassmorphism Translucent Navbar */
        .navbar { background: rgba(9, 9, 11, 0.8); backdrop-filter: blur(12px); padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #1e1e24; position: sticky; top: 0; z-index: 100; }
        .logo { font-size: 20px; font-weight: 800; letter-spacing: -1px; text-transform: uppercase; } .logo span { color: #facc15; }
        .user-panel { display: flex; align-items: center; gap: 20px; font-size: 14px; }
        .badge { padding: 5px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .role-admin { background: #7f1d1d; color: #fca5a5; border: 1px solid #b91c1c; } 
        .role-customer { background: #1e1b4b; color: #e0e7ff; border: 1px solid #4338ca; }
        .btn-logout { font-size: 12px; text-decoration: none; padding: 8px 16px; border-radius: 6px; background: #18181b; color:#a1a1aa; font-weight:600; border: 1px solid #27272a; transition: all 0.2s; }
        .btn-logout:hover { background: #f43f5e; color: white; border-color: #f43f5e; }

        .wrapper { max-width: 1300px; margin: 0 auto; padding: 40px 40px; }
        
        /* Hero Banner Section */
        .hero-banner { text-align: center; margin-bottom: 60px; margin-top: 20px; }
        .hero-banner h1 { font-size: 56px; font-weight: 800; text-transform: uppercase; letter-spacing: -2px; margin: 0; line-height: 1; }
        .hero-banner p { color: #71717a; font-size: 16px; margin: 12px 0 0 0; font-weight: 500; }

        /* Search Bar Streetwear Look */
        .search-container { background: #141417; border: 1px solid #27272a; padding: 6px 6px 6px 18px; border-radius: 30px; margin-bottom: 50px; display: flex; align-items: center; max-width: 600://; margin-left: auto; margin-right: auto; }
        .search-input { flex: 1; border: none; background: transparent; font-size: 14px; font-family: inherit; color: white; } .search-input:focus { outline:none; }
        .btn-search { background: #fafafa; color: #09090b; border: none; padding: 10px 28px; border-radius: 25px; font-weight: 700; cursor: pointer; font-size: 13px; text-transform: uppercase; transition: opacity 0.2s; }
        .btn-search:hover { opacity: 0.9; }

        /* Minimalist Tabs Lines */
        .tabs { display: flex; justify-content: center; gap: 30px; margin-bottom: 50px; border-bottom: 1px solid #18181b; padding-bottom: 2px; }
        .tab { font-size: 14px; font-weight: 700; text-decoration: none; color: #71717a; text-transform: uppercase; letter-spacing: 0.5px; padding-bottom: 14px; position: relative; transition: color 0.2s; }
        .tab:hover { color: #fafafa; }
        .tab.active { color: #facc15; }
        .tab.active::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 2px; background: #facc15; }

        /* Masonry-Vibe Premium Card Grid */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 40px; }
        .card { background: #141417; border-radius: 0px; overflow: hidden; border: 1px solid #1e1e24; display: flex; flex-direction: column; position: relative; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        .card:hover { transform: translateY(-8px); border-color: #facc15; box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
        
        /* Square Aspect Ratio Image Box */
        .img-box { width: 100%; aspect-ratio: 1/1; background: #0c0c0e; overflow: hidden; position: relative; } 
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
        .card:hover .img-box img { transform: scale(1.06); }
        
        /* Floating Price Tag inside Image Box */
        .price-tag { position: absolute; bottom: 20px; left: 20px; background: #fafafa; color: #09090b; padding: 6px 14px; font-weight: 800; font-size: 15px; border-radius: 2px; }

        .card-body { padding: 24px; display: flex; flex-direction: column; justify-content: space-between; flex-grow: 1; background: #141417; }
        .sneaker-brand { font-size: 11px; color: #71717a; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px; display: block; }
        .sneaker-title { margin: 0 0 16px 0; font-size: 20px; font-weight: 700; line-height: 1.2; letter-spacing: -0.5px; }
        .spec-pill { background: #1e1e24; color: #d4d4d8; padding: 6px 12px; font-size: 11px; font-weight: 600; text-transform: uppercase; border-radius: 4px; display: inline-block; }

        .btn-buy { background: transparent; color: white; text-decoration: none; padding: 14px; border-radius: 0px; text-align: center; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; border: 1px solid #3f3f46; margin-top: 24px; transition: all 0.2s; }
        .btn-buy:hover { background: white; color: #09090b; border-color: white; }

        /* ADMIN STYLE OVERHAUL */
        .stats-stripe { display: flex; gap: 24px; margin-bottom: 50px; }
        .stats-box { background: #141417; border: 1px solid #1e1e24; padding: 24px; border-radius: 8px; flex: 1; display: flex; justify-content: space-between; align-items: center; }
        .stats-box h5 { margin: 0; font-size: 11px; color: #71717a; text-transform: uppercase; letter-spacing: 1px; }
        .stats-box p { margin: 6px 0 0 0; font-size: 28px; font-weight: 800; color: #facc15; }
        
        .section-title { font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 24px; margin-top: 50px; border-left: 4px solid #facc15; padding-left: 14px; }
        
        table { width: 100%; border-collapse: collapse; background: #141417; border-radius: 8px; overflow: hidden; border: 1px solid #1e1e24; margin-bottom: 40px; }
        th, td { padding: 18px 24px; text-align: left; font-size: 14px; } 
        th { background: #0c0c0e; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color:#a1a1aa; border-bottom: 1px solid #1e1e24; } 
        td { border-bottom: 1px solid #1e1e24; color: #e4e4e7; }
        
        .admin-grid { display: flex; gap: 30px; margin-bottom: 50px; }
        .form-panel { background: #141417; padding: 32px; border-radius: 8px; border: 1px solid #1e1e24; flex: 1; }
        .form-panel h3 { margin-top: 0; font-size: 20px; font-weight: 700; margin-bottom: 24px; text-transform: uppercase; letter-spacing: -0.5px; }
        .form-group { margin-bottom: 18px; } .form-group label { display: block; margin-bottom: 8px; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #a1a1aa; }
        .form-group input, .form-group select { width: 100%; padding: 12px 16px; background: #0c0c0e; border: 1px solid #27272a; border-radius: 6px; font-family: inherit; color: white; box-sizing: border-box; font-size: 14px; }
        .form-group input:focus { border-color: #facc15; outline: none; }
        
        .btn-trash { color: #f43f5e; text-decoration: none; font-weight: 700; font-size: 12px; text-transform: uppercase; background: rgba(244,63,94,0.1); padding: 6px 14px; border-radius: 4px; border: 1px solid rgba(244,63,94,0.2); }
        .btn-trash:hover { background: #f43f5e; color: white; }
        .toast { background: #064e3b; border: 1px solid #059669; padding: 16px 24px; border-radius: 6px; margin-bottom: 32px; color: #34d399; font-weight: 600; font-size: 14px; text-align: center; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">Naza<span>Studio.</span></div>
    <div class="user-panel">
        <span>👤 <strong><?= $_SESSION['username']; ?></strong></span>
        <span class="badge <?= $role_user == 'admin' ? 'role-admin' : 'role-customer' ?>"><?= $role_user; ?></span>
        <a href="logout.php" class="btn-logout">Sign Out</a>
    </div>
</div>

<div class="wrapper">
    <?php if (isset($_GET['status']) && $_GET['status'] == 'ordered'): ?>
        <div class="toast">✦ ACQUIRED: Permintaan order berhasil dilempar ke antrean verifikasi Naza Studio.</div>
    <?php endif; ?>

    <div class="hero-banner">
        <h1>DROP VAULT COLLECTION</h1>
        <p>Kurasi sneaker streetwear orisinal dengan jaminan autentikasi mutlak.</p>
    </div>

    <div class="search-container">
        <form action="index.php" method="GET" style="display:flex; width:100%; gap:12px;">
            <input type="text" name="search" class="search-input" placeholder="Cari siluet, model, atau brand sneaker..." value="<?= htmlspecialchars($kata_kunci ?? '') ?>">
            <button type="submit" class="btn-search">Search</button>
        </form>
    </div>

    <!-- ======================================================== -->
    <!-- VIEW: CUSTOMER GALLERY                                   -->
    <!-- ======================================================== -->
    <?php if ($role_user == 'customer'): ?>
        <div class="tabs">
            <a href="index.php?category=all" class="tab <?= $kategori_aktif == 'all' ? 'active' : '' ?>">All Drops</a>
            <a href="index.php?category=basketball" class="tab <?= $kategori_aktif == 'basketball' ? 'active' : '' ?>">Basketball</a>
            <a href="index.php?category=running" class="tab <?= $kategori_aktif == 'running' ? 'active' : '' ?>">Running</a>
            <a href="index.php?category=casual" class="tab <?= $kategori_aktif == 'casual' ? 'active' : '' ?>">Casual</a>
        </div>

        <div class="grid">
            <!-- RENDER SPORT SEED -->
            <?php foreach ($listSport as $s): 
                $sub = tentukanSubKategori($s->getMerk(), $s->getNamaModel());
                if ($kategori_aktif != 'all' && $kategori_aktif != $sub['slug']) continue;
            ?>
                <div class="card">
                    <div class="img-box">
                        <img src="<?= dapatkanFotoSepatu($s->getMerk(), $s->getNamaModel()) ?>" alt="Sneakers">
                        <div class="price-tag">IDR <?= number_format($s->getHarga()/1000, 0, ',', '.') ?>K</div>
                    </div>
                    <div class="card-body">
                        <div>
                            <span class="sneaker-brand"><?= $s->getMerk() ?> // <?= $sub['label'] ?></span>
                            <h4 class="sneaker-title"><?= $s->getNamaModel() ?></h4>
                            <span class="spec-pill">⚙️ SOL: <?= $s->getTeknologiSol() ?></span>
                        </div>
                        <a href="index.php?buy_id=<?= $s->getId() ?>" class="btn-buy" onclick="return confirm('Konfirmasi pengambilan drop sneaker ini?')">Claim Drop</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- RENDER CASUAL SEED -->
            <?php foreach ($listCasual as $c): 
                $sub = tentukanSubKategori($c->getMerk(), $c->getNamaModel());
                if ($kategori_aktif != 'all' && $kategori_aktif != $sub['slug']) continue;
            ?>
                <div class="card">
                    <div class="img-box">
                        <img src="<?= dapatkanFotoSepatu($c->getMerk(), $c->getNamaModel()) ?>" alt="Sneakers">
                        <div class="price-tag">IDR <?= number_format($c->getHarga()/1000, 0, ',', '.') ?>K</div>
                    </div>
                    <div class="card-body">
                        <div>
                            <span class="sneaker-brand"><?= $c->getMerk() ?> // <?= $sub['label'] ?></span>
                            <h4 class="sneaker-title"><?= $c->getNamaModel() ?></h4>
                            <span class="spec-pill">🧶 UPPER: <?= $c->getBahanUtama() ?></span>
                        </div>
                        <a href="index.php?buy_id=<?= $c->getId() ?>" class="btn-buy" onclick="return confirm('Konfirmasi pengambilan drop sneaker ini?')">Claim Drop</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <!-- ======================================================== -->
    <!-- VIEW: ADMIN MANAGEMENT                                   -->
    <!-- ======================================================== -->
    <?php else: ?>
        <div class="stats-stripe">
            <div class="stats-box"><div><h5>Performance Segment</h5><p><?= $totalSport; ?></p></div><div style="font-size:24px;">⚡</div></div>
            <div class="stats-box"><div><h5>Streetwear Segment</h5><p><?= $totalCasual; ?></p></div><div style="font-size:24px;">✨</div></div>
            <div class="stats-box"><div><h5>Incoming Requests</h5><p><?= count($listPesanan); ?></p></div><div style="font-size:24px;">📥</div></div>
        </div>

        <div class="section-title" style="color: #facc15;">📥 Antrean Verifikasi Transaksi Masuk</div>
        <table>
            <thead><tr><th>ID Order</th><th>Buyer Account</th><th>Product Item</th><th>Value</th><th>Timestamp</th><th>Status</th></tr></thead>
            <tbody>
                <?php if (empty($listPesanan)): ?><tr><td colspan="6" style="text-align:center; color:#71717a; font-style:italic; padding: 30px;">Belum ada pesanan masuk.</td></tr><?php else: ?>
                    <?php foreach ($listPesanan as $p): ?>
                        <tr><td>#<?= $p['id_order'] ?></td><td><strong><?= $p['username'] ?></strong></td><td><?= $p['merk'] ?> <?= $p['nama_model'] ?></td><td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td><td><?= $p['tanggal_order'] ?></td><td><span style="color:#facc15; font-weight:700;">⏳ <?= strtoupper($p['status_order']) ?></span></td></tr>
                    <?php endforeach; ?><?php endif; ?>
            </tbody>
        </table>

        <!-- FORM INPUT DATA BARU -->
        <div class="admin-grid">
            <div class="form-panel">
                <h3>+ Add Performance Shoe</h3>
                <form action="index.php" method="POST">
                    <div class="form-group"><label>Brand</label><input type="text" name="merk" required placeholder="Nike, Adidas..."></div>
                    <div class="form-group"><label>Model Name</label><input type="text" name="model" required placeholder="e.g. Air Zoom"></div>
                    <div class="form-group"><label>Price (IDR)</label><input type="number" name="harga" required placeholder="2500000"></div>
                    <div class="form-group"><label>Allocated Stock</label><input type="number" name="stok" required></div>
                    <div class="form-group"><label>Sports Segment</label><input type="text" name="olahraga" required placeholder="Basketball / Running"></div>
                    <div class="form-group"><label>Cushioning Tech</label><input type="text" name="sol" required placeholder="Zoom Air / Ultraboost"></div>
                    <button type="submit" name="add_sport" class="btn-buy" style="width:100%; border:none; cursor:pointer; background: #fafafa; color: #09090b;">Release To Vault</button>
                </form>
            </div>
            <div class="form-panel">
                <h3>+ Add Lifestyle/Casual</h3>
                <form action="index.php" method="POST">
                    <div class="form-group"><label>Brand</label><input type="text" name="merk" required placeholder="Vans, Converse..."></div>
                    <div class="form-group"><label>Model Name</label><input type="text" name="model" required></div>
                    <div class="form-group"><label>Price (IDR)</label><input type="number" name="harga" required></div>
                    <div class="form-group"><label>Allocated Stock</label><input type="number" name="stok" required></div>
                    <div class="form-group"><label>Primary Material</label><input type="text" name="bahan" required placeholder="Suede / Canvas / Leather"></div>
                    <div class="form-group"><label>Lacing Type</label><select name="tali"><option value="1">Laced (Menggunakan Tali)</option><option value="0">Slip-On (Tanpa Tali)</option></select></div>
                    <button type="submit" name="add_casual" class="btn-buy" style="width:100%; border:none; cursor:pointer; background: #fafafa; color: #09090b;">Release To Vault</button>
                </form>
            </div>
        </div>

        <!-- MANAJEMEN INVENTARIS PRODUK -->
        <div class="section-title">⚙️ Stock Control — Performance Segment</div>
        <table>
            <thead><tr><th>ID</th><th>Brand</th><th>Model Title</th><th>Price</th><th>Available Stock</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($listSport as $s): ?>
                    <tr><td><?= $s->getId(); ?></td><td><strong><?= strtoupper($s->getMerk()); ?></strong></td><td><?= $s->getNamaModel(); ?></td><td>Rp <?= number_format($s->getHarga(), 0, ',', '.'); ?></td><td><?= $s->getStok(); ?> Pairs</td><td><a href="index.php?del=<?= $s->getId(); ?>" class="btn-trash" onclick="return confirm('Hapus entitas produk?')">Vault Burn</a></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="section-title">⚙️ Stock Control — Lifestyle Segment</div>
        <table>
            <thead><tr><th>ID</th><th>Brand</th><th>Model Title</th><th>Price</th><th>Available Stock</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($listCasual as $c): ?>
                    <tr><td><?= $c->getId(); ?></td><td><strong><?= strtoupper($c->getMerk()); ?></strong></td><td><?= $c->getNamaModel(); ?></td><td>Rp <?= number_format($c->getHarga(), 0, ',', '.'); ?></td><td><?= $c->getStok(); ?> Pairs</td><td><a href="index.php?del=<?= $c->getId(); ?>" class="btn-trash" onclick="return confirm('Hapus entitas produk?')">Vault Burn</a></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>