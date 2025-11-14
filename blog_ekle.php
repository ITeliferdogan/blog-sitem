<?php 
include  'config.php'; 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Ekle</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            
        }

        body {
    background-color:rgb(246, 247, 240);
    background-image: url('flags/t2.jpeg');
    background-size: cover; /* Görseli ekrana sığdırmak için */
    background-position: center; /* Görseli ortalamak için */
    background-repeat: no-repeat; /* Görselin tekrarlanmaması için */
    
    color: #333;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    height: 100vh;
}


        /* Navigation Menu */
        nav {
            background-color: #1e3c72; /* Lacivert renk */
            width: 100%;
            padding: 12px 0;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid #ffcc00;
            position: fixed; /* Menü sabitlenecek */
            top: 0; /* En üstte sabitle */
            left: 0; /* Sayfa soluna sabitle */
            z-index: 1000; /* Diğer içeriklerin üstünde görünmesi için */
        }

        nav {
    background-color: #121212; /* Daha koyu arka plan */
    padding: 12px 0;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5); /* Derinlik efekti */
}

nav a {
    color: #e0e0e0; /* Açık gri yazı */
    text-decoration: none;
    margin: 0 18px;
    font-weight: bold;
    font-size: 16px;
    transition: color 0.3s ease;
}

nav a:hover {
    color: #90caf9; /* Mavi tonlu hover efekti */
    text-shadow: 0 0 5px rgba(144, 202, 249, 0.7);
}


        /* Form Container */
        .form-container {
            background-color:rgb(161, 163, 102);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            margin-top: 80px; /* Menü yüksekliği kadar boşluk bırak */
        }

        .form-container h2 {
            text-align: center;
            color: #2a5298;
            margin-bottom: 20px;
        }

        .form-container input[type="text"],
        .form-container textarea {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
            transition: border-color 0.3s ease;
        }

        .form-container input[type="text"]:focus,
        .form-container textarea:focus {
            border-color: #2a5298;
            outline: none;
        }

        .form-container input[type="submit"] {
            background-color: #2a5298;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .form-container input[type="submit"]:hover {
            background-color: #1e3c72;
        }

        .form-container .message {
            text-align: center;
            color: #28a745;
            margin-top: 20px;
        }

        .form-container .message.error {
            color:rgb(161, 84, 143);
        }

        .form-container textarea {
            height: 200px;
            resize: vertical;
        }
    </style>
</head>
<body>

<!-- Navigation Menu -->
<nav>
    <a href="hakkimda.php">Hakkımda</a>
    <a href="index.php">Ana Sayfa</a>
    <a href="misafir_kayıt.php">Kayıt Ol</a>
</nav>

<div class="form-container">
    <h2>Yeni Blog Yazısı Ekle</h2>
<form method="post" action="blog_ekle.php" enctype="multipart/form-data">
        <input type="text" name="baslik" placeholder="Başlık" required><br>
        <textarea name="icerik" placeholder="İçerik yazın..." required></textarea><br>
        <input type="file" name="foto" accept="image/*">
        <input type="submit" value="Blog Ekle">
    </form>

    <?php
    if ($_POST) {
        $baslik = $_POST['baslik'];
        $icerik = $_POST['icerik'];
        if (!empty($baslik) && !empty($icerik)) {
            $conn->query("INSERT INTO blog_yazilari (baslik, icerik, tarih) VALUES ('$baslik', '$icerik', CURDATE())");
            echo "<div class='message'>Blog eklendi!</div>";
        } else {
            echo "<div class='message error'>Başlık ve içerik boş olamaz!</div>";
        }
    }
    ?>
</div>

</body>
</html>
