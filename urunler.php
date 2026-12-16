<?php
require "db.php";

$urunler = $db->query("SELECT u.*, k.kategori_adi 
                       FROM urunler u 
                       LEFT JOIN kategoriler k ON u.katagori_id = k.id 
                       WHERE u.aktif = 1 
                       ORDER BY u.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürünler - Hayal Atölyesi AI</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #0f0f0f;
            color: #fff;
        }
        header {
            background-color: #1a1a1a;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ff2d95;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #ff2d95;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 22px;
            font-size: 15px;
            transition: 0.3s;
        }
        nav a:hover { color: #ff2d95; }
        .page-title {
            text-align: center;
            padding: 50px 20px 20px;
        }
        .page-title h1 {
            font-size: 34px;
            color: #ff2d95;
        }
        .products {
            display: flex;
            justify-content: center;
            gap: 28px;
            padding: 30px 30px 80px;
            flex-wrap: wrap;
        }
        .product-card {
            background-color: #1a1a1a;
            width: 290px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #333;
            transition: 0.3s;
        }
        .product-card:hover {
            border-color: #ff2d95;
            transform: translateY(-7px);
        }
        .product-image {
            height: 190px;
            background-color: #2a2a2a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 14px;
            overflow: hidden;
        }
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .product-info {
            padding: 18px;
        }
        .category {
            color: #ff2d95;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .product-info h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }
        .product-info p {
            color: #999;
            font-size: 14px;
            margin-bottom: 14px;
            line-height: 1.5;
            height: 42px;
            overflow: hidden;
        }
        .price {
            font-size: 20px;
            font-weight: bold;
            color: #ff2d95;
            margin-bottom: 14px;
        }
        .btn {
            display: inline-block;
            background-color: #ff2d95;
            color: white;
            padding: 9px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn:hover {
            background-color: #e02684;
        }
        footer {
            text-align: center;
            padding: 22px;
            background-color: #1a1a1a;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #333;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">Hayal Atölyesi AI</div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="urunler.php">Ürünler</a>
        <a href="siparis.php">Sipariş Ver</a>
        <a href="ai-tasarim.php">AI Tasarım</a>
        <a href="admin/login.php">Admin</a>
    </nav>
</header>

<div class="page-title">
    <h1>Ürünlerimiz</h1>
</div>

<section class="products">
    <?php if (count($urunler) > 0): ?>
        <?php foreach ($urunler as $urun): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if (!empty($urun['resim'])): ?>
                        <img src="images/<?= htmlspecialchars($urun['resim']) ?>" 
                             alt="<?= htmlspecialchars($urun['urun_adi']) ?>"
                             onerror="this.parentNode.innerHTML='<div style=\'color:#ff6b6b;font-size:13px;text-align:center;padding:15px;\'>Resim yok<br><small><?= htmlspecialchars($urun['resim']) ?></small></div>';">
                    <?php else: ?>
                        <div style="color:#ff6b6b; font-size:13px; text-align:center;">Resim yok</div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="category"><?= htmlspecialchars($urun['kategori_adi'] ?? 'Kategori Yok') ?></div>
                    <h3><?= htmlspecialchars($urun['urun_adi']) ?></h3>
                    <p><?= htmlspecialchars($urun['aciklama']) ?></p>
                    <div class="price"><?= number_format($urun['fiyat'], 2) ?> ₺</div>
                    <a href="siparis.php" class="btn">Sipariş Ver</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color:#aaa; text-align:center;">Henüz ürün eklenmemiş.</p>
    <?php endif; ?>
</section>

<footer>
    ©️ 2026 Hayal Atölyesi AI - Tüm hakları saklıdır.
</footer>

</body>
</html>