<?php
require "db.php";
$kategoriler = $db->query("SELECT * FROM kategoriler WHERE aktif = 1")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hayal Atölyesi AI</title>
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
        .hero {
            text-align: center;
            padding: 90px 20px;
            background: linear-gradient(to bottom, #1a1a1a, #0f0f0f);
        }
        .hero h1 {
            font-size: 46px;
            color: #ff2d95;
            margin-bottom: 18px;
            line-height: 1.3;
        }
        .hero p {
            font-size: 18px;
            color: #bbb;
            max-width: 650px;
            margin: 0 auto 35px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background-color: #ff2d95;
            color: white;
            padding: 13px 32px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
            margin: 0 8px;
        }
        .btn:hover {
            background-color: #e02684;
            transform: scale(1.05);
        }
        .btn-outline {
            background: transparent;
            border: 2px solid #ff2d95;
        }
        .btn-outline:hover {
            background-color: #ff2d95;
        }
        .categories {
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 50px 20px 80px;
            flex-wrap: wrap;
        }
        .card {
            background-color: #1a1a1a;
            width: 270px;
            padding: 28px 22px;
            border-radius: 14px;
            text-align: center;
            border: 1px solid #333;
            transition: 0.3s;
        }
        .card:hover {
            border-color: #ff2d95;
            transform: translateY(-7px);
        }
        .card h3 {
            color: #ff2d95;
            margin-bottom: 12px;
            font-size: 20px;
        }
        .card p {
            color: #999;
            font-size: 14px;
            line-height: 1.5;
        }
        footer {
            text-align: center;
            padding: 25px;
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

<section class="hero">
    <h1>Siz Hayal Edin,<br>Biz Gerçeğe Dönüştürelim</h1>
    <p>Şönil çiçek buketleri, kişiye özel anahtarlıklar ve anı takvimlerinizi yapay zeka destekli tasarım ile oluşturuyoruz.</p>
    <a href="urunler.php" class="btn">Ürünleri İncele</a>
    <a href="siparis.php" class="btn btn-outline">Sipariş Ver</a>
</section>

<section class="categories">
    <?php foreach ($kategoriler as $kategori): ?>
        <div class="card">
            <h3><?= htmlspecialchars($kategori['kategori_adi']) ?></h3>
            <p><?= htmlspecialchars($kategori['aciklama']) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<footer>
    ©️ 2026 Hayal Atölyesi AI - Tüm hakları saklıdır.
</footer>

</body>
</html>
