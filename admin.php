<?php
session_start();
if (!isset($_SESSION['mail']) || $_SESSION['mail'] !== 'elif.erdogan367@gmail.com') {
    header('Location: giris.php');
    exit();
}

include 'config.php';

$mesaj = "";

// Blog Ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['baslik'], $_POST['icerik'])) {
    $baslik = trim($_POST['baslik']);
    $icerik = trim($_POST['icerik']);
    $tarih = date('Y-m-d');
    $admin_id = 1;

    $stmt = $conn->prepare("INSERT INTO blog_yazilari (baslik, icerik, tarih, admin_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $baslik, $icerik, $tarih, $admin_id);
    if ($stmt->execute()) {
        $blog_id = $stmt->insert_id;
        $mesaj = "<span style='color:green;'>Blog başarıyla eklendi.</span>";

        if (!empty($_FILES['resimler']['name'][0])) {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            foreach ($_FILES['resimler']['tmp_name'] as $key => $tmp_name) {
                $dosyaAdi = basename($_FILES['resimler']['name'][$key]);
                $hedefYol = $uploadDir . time() . "_" . $dosyaAdi;
                if (move_uploaded_file($tmp_name, $hedefYol)) {
                    $resimEkle = $conn->prepare("INSERT INTO blog_resimler (blog_id, resim_yolu) VALUES (?, ?)");
                    $resimEkle->bind_param("is", $blog_id, $hedefYol);
                    $resimEkle->execute();
                }
            }
        }
    } else {
        $mesaj = "<span style='color:red;'>Hata: " . $stmt->error . "</span>";
    }
}

// Blog Silme
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    $id = (int)$_GET['sil'];
    $stmt = $conn->prepare("DELETE FROM blog_yazilari WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

// Resim Silme
if (isset($_GET['resim_sil'])) {
    $id = (int)$_GET['resim_sil'];
    $stmt = $conn->prepare("DELETE FROM blog_resimler WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

// Yeni Resim Ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resim_ekle_blog_id'])) {
    $blog_id = (int)$_POST['resim_ekle_blog_id'];
    if (!empty($_FILES['yeni_resimler']['name'][0])) {
        foreach ($_FILES['yeni_resimler']['tmp_name'] as $key => $tmp_name) {
            $dosyaAdi = basename($_FILES['yeni_resimler']['name'][$key]);
            $hedefYol = "uploads/" . time() . "_" . $dosyaAdi;
            if (move_uploaded_file($tmp_name, $hedefYol)) {
                $ekle = $conn->prepare("INSERT INTO blog_resimler (blog_id, resim_yolu) VALUES (?, ?)");
                $ekle->bind_param("is", $blog_id, $hedefYol);
                $ekle->execute();
            }
        }
    }
    header("Location: admin.php");
    exit();
}

$bloglar = $conn->query("SELECT * FROM blog_yazilari ORDER BY tarih DESC");
$yorumlar = $conn->query("SELECT yorumlar.*, misafirler.ad, misafirler.soyad, misafirler.meslek_adi FROM yorumlar LEFT JOIN misafirler ON yorumlar.mail = misafirler.mail ORDER BY tarih DESC");
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Admin Paneli</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f4f4;
            display: flex;
        }

        .sidebar {
            width: 50%;
            padding: 2rem;
            background: #fff;
        }

        .rightbar {
            width: 50%;
            padding: 2rem;
            background: #f9f9f9;
            border-left: 1px solid #ccc;
            overflow-y: auto;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
        }

        button {
            padding: 0.5rem 1rem;
            cursor: pointer;
        }

        .blog {
            border: 1px solid #ccc;
            margin-bottom: 1rem;
            padding: 1rem;
        }

        .blog h4 {
            margin: 0;
            cursor: pointer;
        }

        .resimler img {
            max-height: 100px;
            margin: 5px;
            border: 1px solid #ccc;
        }

        .resim-sil {
            color: red;
            cursor: pointer;
            margin-left: 5px;
        }

        .yorum {
            border-bottom: 1px solid #ddd;
            padding: 5px;
        }

        .anasayfa {
            display: inline-block;
            padding: 12px 24px;
            font-size: 16px;
            font-family: 'Segoe UI', sans-serif;
            color: white;
            background-color: #2a5298;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .anasayfa:hover {
            background-color: #1c3c72;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }


    </style>
    <script>
        function toggleResimler(id) {
            var x = document.getElementById('resimler_' + id);
            x.style.display = (x.style.display === 'none') ? 'block' : 'none';
        }

        function silYorum(id) {
            if (confirm("Yorumu silmek istiyor musunuz?")) {
                window.location.href = 'yorum_sil.php?id=' + id;
            }
        }
    </script>
</head>

<body>

    <div class="sidebar">
        <h2>Blog Ekle</h2>
        <div><?php echo $mesaj; ?></div>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="baslik" placeholder="Başlık" required>
            <textarea name="icerik" rows="6" placeholder="İçerik" required></textarea>
            <input type="file" name="resimler[]" multiple accept="image/*">
            <button type="submit">Ekle</button>
        </form>

        <h2>Bloglar</h2>
        <?php while ($b = $bloglar->fetch_assoc()): ?>
            <div class="blog">
                <h4 onclick="toggleResimler(<?php echo $b['id']; ?>)"><?php echo htmlspecialchars($b['baslik']); ?></h4>
                <a href="?sil=<?php echo $b['id']; ?>">Sil</a>
                <div id="resimler_<?php echo $b['id']; ?>" style="display:none;">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="resim_ekle_blog_id" value="<?php echo $b['id']; ?>">
                        <input type="file" name="yeni_resimler[]" multiple accept="image/*">
                        <button type="submit">Yeni Resim Ekle</button>
                    </form>
                    <div class="resimler">
                        <?php
                        $r = $conn->query("SELECT * FROM blog_resimler WHERE blog_id = " . $b['id']);
                        while ($res = $r->fetch_assoc()): ?>
                            <div style="display:inline-block;position:relative;">
                                <img src="<?php echo $res['resim_yolu']; ?>">
                                <a href="?resim_sil=<?php echo $res['id']; ?>" class="resim-sil">X</a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="rightbar">
        <a href="index.php" type="button" class="anasayfa">anasayfaya dön</a>
                            <a href="logout.php">çıkış yap</a>
        <h2>Yorumlar</h2>
        <form method="GET">
            <input type="text" name="filtre" placeholder="Ad, soyad, meslek ile filtrele">
            <button type="submit">Filtrele</button>
        </form>

        <?php
        $filtre = isset($_GET['filtre']) ? strtolower(trim($_GET['filtre'])) : '';
        while ($y = $yorumlar->fetch_assoc()):
            $adsoyadmeslek = strtolower($y['ad'] . ' ' . $y['soyad'] . ' ' . ($y['meslek_adi'] ?? ''));
            if ($filtre === '' || strpos($adsoyadmeslek, $filtre) !== false):
        ?>
                <div class="yorum">
                    <strong><?php echo htmlspecialchars($y['ad'] . ' ' . $y['soyad']); ?></strong> (<?php echo htmlspecialchars($y['meslek_adi'] ?? ''); ?>)
                    <p><?php echo htmlspecialchars($y['yorum']); ?></p>
                    <a href="yorum_sil.php?id=<?php echo $y['id']; ?>" class="resim-sil">&#128465;</a>
                </div>
        <?php endif;
        endwhile; ?>
    </div>

</body>

</html>