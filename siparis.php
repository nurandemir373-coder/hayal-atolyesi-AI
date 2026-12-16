<?php
require "db.php";

$mesaj = "";
$urunler = $db->query("SELECT id, urun_adi, fiyat FROM urunler WHERE aktif = 1")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $musteri_adi = $_POST["musteri_adi"];
    $musteri_telefon = $_POST["musteri_telefon"];
    $musteri_email = $_POST["musteri_email"];
    $adres = $_POST["adres"];
    $urun_id = $_POST["urun_id"];
    $adet = $_POST["adet"];
    $secilen_renkler = $_POST["secilen_renkler"];
    $ai_hediye_notu = $_POST["ai_hediye_notu"];

    // Ürün fiyatını al
    $urun_sorgu = $db->prepare("SELECT fiyat FROM urunler WHERE id = ?");
    $urun_sorgu->execute([$urun_id]);
    $urun = $urun_sorgu->fetch();
    $toplam_fiyat = $urun["fiyat"] * $adet;

    $ekle = $db->prepare("INSERT INTO siparisler 
        (musteri_adi, musteri_telefon, musteri_email, adres, urun_id, adet, secilen_renkler, ai_hediye_notu, toplam_fiyat, siparis_durumu) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Hazırlanıyor')");

    $sonuc = $ekle->execute([
        $musteri_adi,
        $musteri_telefon,
        $musteri_email,
        $adres,
        $urun_id,
        $adet,
        $secilen_renkler,
        $ai_hediye_notu,
        $toplam_fiyat
    ]);

    if ($sonuc) {
        $mesaj = "Siparişiniz başarıyla alındı! En kısa sürede sizinle iletişime geçeceğiz.";
    } else {
        $mesaj = "Sipariş alınırken bir hata oluştu. Lütfen tekrar deneyin.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Ver - Hayal Atölyesi AI</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #111;
            color: white;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #1a1a1a;
            padding: 15px 30px;
            border-bottom: 2px solid #ff2d95;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            color: #ff2d95;
            font-weight: bold;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        nav a:hover {
            color: #ff2d95;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background-color: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #333;
        }
        h1 {
            color: #ff2d95;
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #ccc;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #444;
            border-radius: 6px;
            background-color: #222;
            color: white;
            box-sizing: border-box;
        }
        textarea {
            height: 80px;
            resize: vertical;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #ff2d95;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #e02684;
        }
        .mesaj {
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 6px;
            background-color: #2ecc71;
            color: #111;
            font-weight: bold;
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

<div class="container">
    <h1>Sipariş Ver</h1>

    <?php if ($mesaj): ?>
        <div class="mesaj"><?= $mesaj ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Ad Soyad</label>
        <input type="text" name="musteri_adi" required>

        <label>Telefon</label>
        <input type="text" name="musteri_telefon" required>

        <label>E-posta</label>
        <input type="email" name="musteri_email">

        <label>Adres</label>
        <textarea name="adres" required></textarea>

        <label>Ürün Seçin</label>
        <select name="urun_id" required>
            <option value="">Seçiniz</option>
            <?php foreach ($urunler as $urun): ?>
                <option value="<?= $urun['id'] ?>">
                    <?= htmlspecialchars($urun['urun_adi']) ?> - <?= number_format($urun['fiyat'], 2) ?> ₺
                </option>
            <?php endforeach; ?>
        </select>

        <label>Adet</label>
        <input type="number" name="adet" value="1" min="1" required>

        <label>İstediğiniz Renkler</label>
        <input type="text" name="secilen_renkler" placeholder="Örn: Pembe, Mor, Beyaz">

        <label>Hediye Notu / Özel İstek</label>
        <textarea name="ai_hediye_notu" placeholder="Varsa özel notunuzu yazın..."></textarea>

        <button type="submit">Siparişi Gönder</button>
    </form>
</div>

</body>
</html>