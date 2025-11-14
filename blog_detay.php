<?php
session_start();
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$sorgu = $conn->prepare("SELECT baslik, icerik FROM blog_yazilari WHERE id = ?");
$sorgu->bind_param("i", $id);
$sorgu->execute();
$sorgu->store_result();

if ($sorgu->num_rows == 0) {
    echo "<p>Blog bulunamadı.</p>";
    exit();
}

$sorgu->bind_result($baslik, $icerik);
$sorgu->fetch();

// Resimleri getir
$resimlerSorgu = $conn->prepare("SELECT resim_yolu FROM blog_resimler WHERE blog_id = ?");
$resimlerSorgu->bind_param("i", $id);
$resimlerSorgu->execute();
$resimler = $resimlerSorgu->get_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($baslik); ?> - Elif'in Blogu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 2rem;
    }
    .container {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .back {
      display: inline-block;
      margin-bottom: 1rem;
      color: #2a5298;
      text-decoration: none;
    }
    h1 {
      color: #2a5298;
      margin-bottom: 1rem;
    }
    p {
      font-size: 1.1rem;
      line-height: 1.6;
    }
    .gallery {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 2rem;
    }
    .gallery img {
      max-width: 100%;
      height: auto;
      max-height: 300px;
      border-radius: 5px;
      object-fit: cover;
      box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<div class="container">
  <a class="back" href="index.php"><i class="fas fa-arrow-left"></i> Geri Dön</a>
  <h1><?php echo htmlspecialchars($baslik); ?></h1>
  <p><?php echo nl2br(htmlspecialchars($icerik)); ?></p>

  <?php if ($resimler->num_rows > 0): ?>
    <div class="gallery">
      <?php while ($resim = $resimler->fetch_assoc()): ?>
        <img src="<?php echo htmlspecialchars($resim['resim_yolu']); ?>" alt="Blog Resmi">
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
