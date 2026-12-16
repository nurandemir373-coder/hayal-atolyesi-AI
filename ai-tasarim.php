<?php

if (file_exists("db.php")) {
    require "db.php";
}

$sonuc = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $urun_turu = $_POST["urun_turu"] ?? "";
    $kullanici_istek = trim($_POST["istek"] ?? "");

    // Yorumlu renk önerileri
    $renkler = [
        "sonil" => [
            "Mavi ile beyaz güzel durur, ferah ve iç açıcı bir buket havası verir.",
            "Mor ve beyaz uyumu çok hoş durur, zarif ve tatlı bir görünüm sağlar.",
            "Kırmızı ile beyaz klasik ve dikkat çekicidir, özel günler için çok yakışır.",
            "Sarı ve beyaz enerjik bir kombin olur, baktıkça neşe verir.",
            "Düz beyaz sade ve temiz durur, her ortama kolayca uyum sağlar."
        ],
        "anahtarlik" => [
            "Maviyle beyaz güzel durur, günlük kullanımda sade ve şık görünür.",
            "Mor ve beyaz uyumu tatlı ve farklı bir tarz katar.",
            "Kırmızı ve beyaz iddialı durur, anahtarlıkta hemen fark edilir.",
            "Sarı ile beyaz canlı ve sıcak bir hava verir.",
            "Düz beyaz minimal ve sade bir duruş sağlar."
        ],
        "takvim" => [
            "Maviyle beyaz güzel durur, masa başında göz yormayan sakin bir hava verir.",
            "Mor ve beyaz uyumu sayfaları daha estetik ve keyifli gösterir.",
            "Kırmızı ve beyaz özel tarihleri öne çıkaran canlı bir uyum yakalar.",
            "Sarı ile beyaz her aya pozitif ve aydınlık bir enerji katar.",
            "Düz beyaz sade ve düzenli bir görünüm sunar."
        ]
    ];

    // Hediye notu şablonları
    $notlar = [
        "sonil" => [
            "Bu çiçekler güzelliğini anlatmaya yetmez ama sana olan hislerime küçük bir tercüman olsun.",
            "Hayatın koşturmacasında bazen güzel şeyleri hatırlatmak gerekir. Mesela ne kadar özel ve kıymetli olduğunu... Bu çiçekler de sana küçük bir hatırlatma olsun.",
            "Dünya biraz daha güzel olsun diye değil, senin dünyan biraz daha güzelleşsin diye..."
        ],
        "anahtarlik" => [
            "Her kapının ardında güzel başlangıçlar, her gününde güzel anılar olsun",
            "Küçük bir detay ama büyük bir anlam taşıyor. Seninle her yerde olsun.",
            "Hayatın hangi yoluna çıkarsak çıkalım, aynı hikâyede kalalım."
        ],
        "takvim" => [
            "Her ay yeni bir anı, her gün seninle daha güzel. Bu takvim senin hikayen için hazırlandı.",
            "Her tarihin bir hikâyesi, her hikâyenin bir hatırası var.",
            "Her sayfasında seninle ilgili bir gülümseme."
        ]
    ];

    if (isset($renkler[$urun_turu], $notlar[$urun_turu])) {
        $renk_oneri = $renkler[$urun_turu][array_rand($renkler[$urun_turu])];
        $not_oneri = $notlar[$urun_turu][array_rand($notlar[$urun_turu])];

        if (!empty($kullanici_istek)) {
            $not_oneri = $not_oneri . " (" . $kullanici_istek . ")";
        }

        $sonuc = [
            "renk" => $renk_oneri,
            "not" => $not_oneri,
            "tur" => $urun_turu
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>AI Tasarım Asistanı - Hayal Atölyesi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #0f0f0f;
            color: white;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #1a1a1a;
            padding: 18px 40px;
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
        nav a:hover { color: #ff2d95; }
        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background-color: #1a1a1a;
            border-radius: 14px;
            border: 1px solid #333;
        }
        h1 {
            color: #ff2d95;
            text-align: center;
            margin-bottom: 10px;
        }
        .aciklama {
            text-align: center;
            color: #aaa;
            margin-bottom: 30px;
            font-size: 15px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #ccc;
        }
        select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #444;
            border-radius: 8px;
            background-color: #222;
            color: white;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #ff2d95;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #e02684;
        }
        .sonuc {
            margin-top: 35px;
            padding: 25px;
            background-color: #222;
            border-radius: 12px;
            border-left: 4px solid #ff2d95;
        }
        .sonuc h3 {
            color: #ff2d95;
            margin-bottom: 15px;
        }
        .sonuc p {
            margin-bottom: 12px;
            line-height: 1.6;
            color: #ddd;
        }
        .etiket {
            font-weight: bold;
            color: #ff2d95;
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
    <h1>AI Tasarım Asistanı</h1>
    <p class="aciklama">Ürün türünü seç, isteğini yaz. Sana renk ve hediye notu önerisi hazırlayayım.</p>

    <form method="POST">
        <label>Ürün Türü</label>
        <select name="urun_turu" required>
            <option value="">Seçiniz</option>
            <option value="sonil">Şönil Çiçek Buketi</option>
            <option value="anahtarlik">Anahtarlık</option>
            <option value="takvim">Anı Takvimi</option>
        </select>

        <label>Ne tarz bir şey istiyorsun? (İsteğe bağlı)</label>
        <textarea name="istek" placeholder="Örn: Sevgiliye romantik bir hediye olsun..."></textarea>

        <button type="submit">AI Önerisini Getir</button>
    </form>

    <?php if ($sonuc): ?>
        <div class="sonuc">
            <h3>AI Önerisi</h3>
            <p><span class="etiket">Önerilen Renkler:</span><br><?= htmlspecialchars($sonuc['renk']) ?></p>
            <p><span class="etiket">Hediye Notu Önerisi:</span><br><?= htmlspecialchars($sonuc['not']) ?></p>
            <p style="margin-top:20px; color:#aaa; font-size:14px;">
                Bu öneriyi beğendiysen <a href="siparis.php" style="color:#ff2d95;">Sipariş Ver</a> sayfasından sipariş oluşturabilirsin.
            </p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>