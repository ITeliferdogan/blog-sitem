<?php
session_start();
include 'config.php';

// Blog Arama
$arama = isset($_GET['ara']) ? trim($_GET['ara']) : '';
$blogSorgu = $conn->prepare("SELECT * FROM blog_yazilari WHERE baslik LIKE CONCAT('%', ?, '%') ORDER BY tarih DESC");
$blogSorgu->bind_param("s", $arama);
$blogSorgu->execute();
$bloglar = $blogSorgu->get_result();

// Yorum Ekleme
$yorum_mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['yorum'])) {
    $yorum = trim($_POST['yorum']);
    $mail = $_SESSION['mail'];
    $tarih = date("Y-m-d H:i:s");
    $stmt = $conn->prepare("INSERT INTO yorumlar (mail, blog_id, yorum, tarih) VALUES (?, NULL, ?, ?)");
    $stmt->bind_param("sss", $mail, $yorum, $tarih);
    if ($stmt->execute()) {
        $yorum_mesaj = '<span style="color:green">Yorum eklendi!</span>';
    } else {
        $yorum_mesaj = '<span style="color:red">Hata: ' . $stmt->error . '</span>';
    }
}

// Yorumları Getir
$yorumlar = $conn->query("SELECT yorumlar.*, misafirler.ad, misafirler.soyad FROM yorumlar LEFT JOIN misafirler ON yorumlar.mail = misafirler.mail WHERE blog_id IS NULL ORDER BY tarih DESC");
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elif'in Gezi Günlüğü</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #121212;
            --accent: #f9a825;
            --bg: #f4f6f8;
            --text: #222;
            --light: #fff;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        nav {
            background: var(--primary);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav .logo {
            color: var(--light);
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        nav .menu a {
            margin-left: 1.5rem;
            color: var(--light);
            text-decoration: none;
            font-weight: 500;
        }

        .hero {
            background: url('flags/ams1.webp') center/cover no-repeat;
            height: 60vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 1px 1px 4px #000;
        }

        .hero p {
            font-size: 1.2rem;
        }

        .section {
            max-width: 1000px;
            margin: 4rem auto;
            padding: 0 1.5rem;
        }

        .about {
            text-align: center;
        }

        .about h2 {
            font-size: 2rem;
            color: var(--primary);
        }

        .about p {
            font-size: 1rem;
            margin: 1rem 0;
        }

        .about a {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background: var(--accent);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }



        .blog-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 1.5rem;
        }

        .blog-card {
            width: 250px;
            background-color: white;
            border-radius: 10px;
            padding: 20px 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-card h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .devam-buton {
            display: inline-block;
            padding: 10px 16px;
            background: #f9a825;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .devam-buton:hover {
            background: #e69500;
        }



        .countries {
            margin-top: 4rem;
            text-align: center;
        }

        .countries h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .country-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
            justify-content: center;
        }

        .country-item {
            width: 200px;
            height: 150px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            text-align: center;
            padding: 10px;
            transition: transform 0.3s;
        }

        .country-item:hover {
            transform: scale(1.05);
        }

        .country-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .country-item img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
        }


        .comment-box {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-top: 3rem;
        }

        footer {
            background: var(--primary);
            color: white;
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 4rem;
        }

        /* İlk sayfadan gelen stiller */
        .arama {
            text-align: center;
            margin-top: 20px;
        }

        .arama input[type=text] {
            padding: 8px;
            width: 300px;
        }

        .buton {
            background: #2a5298;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .yorum-form textarea {
            width: 90%;
            height: 100px;
            padding: 10px;
            resize: none;
        }

        .yorum-form input[type=submit] {
            margin-top: 10px;
        }

        .giris-buton {
            background: var(--accent);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <nav>
        <a class="logo" href="index.php">Elif'in Günlüğü</a>
        <div class="menu">
            <a href="index.php">Ana Sayfa</a>
            <a href="hakkimda.php">Hakkımda</a>
            <a href="misafir_kayıt.php">Kayıt Ol</a>
            <a href="giris.php">Giriş Yap</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Elif'in Gezi Günlüğü</h1>
        <p>Her ülke ayrı bir hikâye...</p>
    </header>

    <section class="section about">
        <h2>Ben Kimim?</h2>
        <p>Merhaba! Ben Elif. Gezdiğim yerleri, tattığım yemekleri ve keşfettiğim kültürleri burada paylaşıyorum. Dünya benim ilham kaynağım!</p>
        <a href="hakkimda.php">Daha Fazla</a>

        <div class="arama">
            <form method="get">
                <input type="text" name="ara" placeholder="Blog başlığı ara..." value="<?php echo htmlspecialchars($arama); ?>">
                <input type="submit" value="Ara" class="buton">
            </form>
        </div>

        <div class="blog-list">
            <h3>Blog Yazıları</h3>
            <div class="blog-cards">
                <?php while ($b = $bloglar->fetch_assoc()): ?>
                    <div class="blog-card">
                        <h4><?php echo htmlspecialchars($b['baslik']); ?></h4>
                        <a href="blog_detay.php?id=<?php echo $b['id']; ?>" class="devam-buton">Devamını Oku</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>



        <div class="countries">
            <h3>Gezdiğim Ülkeler</h3>
            <div class="country-list">
                <div class="country-item">
                    <img src="flags/turk.jpg" alt="Türkiye Bayrağı"> Türkiye
                </div>
                <div class="country-item">
                    <img src="flags/portugal.jpg" alt="Portekiz Bayrağı"> Portekiz
                </div>
                <div class="country-item">
                    <img src="flags/italy.jpg" alt="İtalya Bayrağı"> İtalya
                </div>
            </div>
        </div>


        <div class="comment-box">
            <h3>Yorumlar</h3>
            <?php echo $yorum_mesaj; ?>

            <?php if (isset($_SESSION['mail'])): ?>
                <form method="post" class="yorum-form">
                    <textarea name="yorum" placeholder="Yorumunuzu yazın..." ></textarea><br>
                    <input type="submit" value="Gönder" class="buton">
                </form>
            <?php else: ?>
                <a href="giris.php" class="giris-buton">Yorum Yapmak İçin Giriş Yapın</a>
            <?php endif; ?>

            <div style="margin-top: 20px;">
                <?php while ($y = $yorumlar->fetch_assoc()): ?>
                    <div style="border-bottom: 1px solid #ccc; padding: 10px 0;">
                        <strong><?php echo htmlspecialchars($y['ad'] . ' ' . $y['soyad']); ?>:</strong>
                        <p><?php echo htmlspecialchars($y['yorum']); ?></p>
                        <small><?php echo $y['tarih']; ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Elif'in Gezi Günlüğü. Tüm hakları saklıdır.</p>
    </footer>
</body>

</html>