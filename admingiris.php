<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin']) && isset($_GET['from'])) {
    session_destroy(); // her ihtimale karşı eski session'ı temizle
}

// Giriş işlemi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $eposta = $_POST['eposta'];
    $isim = $_POST['isim'];

    $sql = "SELECT * FROM adminler WHERE eposta = ? AND isim = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $eposta, $isim);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = $isim;
header("Location: blog_ekle.php");
        exit();
    } else {
        $hata = "Geçersiz giriş bilgileri!";
    }
}

// Çıkış işlemi
if (isset($_GET['cikis'])) {
    session_destroy();
    header("Location: admin_giris.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Giriş</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            color: #333;
        }

       /* Navigation */
nav {
    background-color: #121212;
    width: 100%;
    padding: 12px 0;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.logo {
    color: #ffcc00;
    font-weight: bold;
    font-size: 1.5rem;
    text-decoration: none;
}

.nav-links {
    display: flex;
    gap: 20px;
}

.nav-links a {
    color: #e0e0e0;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-links a:hover {
    color: #90caf9;
    text-shadow: 0 0 5px rgba(144, 202, 249, 0.7);
}

.nav-links a i {
    font-size: 1rem;
}


        .container {
            width: 90%;
            max-width: 400px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            color: #00796b;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #1e88e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1565c0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('flags/admınark3.jpg');
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
    width: 90%;
    max-width: 400px;
    margin: 100px auto;
    padding: 30px 40px;
    border-radius: 20px;
    background-color: rgba(255, 255, 255, 0.15); /* yarı saydam arka plan */
    backdrop-filter: blur(10px); /* arka planı flu yapar */
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25); /* yumuşak gölge */
    text-align: center;
    color: #fff;
}

        h2 {
            margin-bottom: 25px;
            color: #1e3c72;
        }

        input[type="email"],
        input[type="text"],
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        input[type="submit"] {
            background-color: #1e3c72;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #16325c;
        }

        .logout {
            margin-top: 30px;
        }

        .logout a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #ff6f61;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .logout a:hover {
            background-color: #d64c3f;
        }

        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<!-- Navigation -->
<nav>
    <div class="nav-container">
        <a href="index.php" class="logo">ElfTravel</a>
        <div class="nav-links">
            <a href="hakkimda.php"><i class="fas fa-user"></i> Hakkımda</a>
            <a href="index.php"><i class="fas fa-home"></i> Ana Sayfa</a>
            <a href="misafir_kayıt.php"><i class="fas fa-user-plus"></i> Kayıt Ol</a>
            <a href="#"><i class="fas fa-envelope"></i> İletişim</a>
        </div>
    </div>
</nav>

<div class="container">
<?php if (!isset($_SESSION['admin'])): ?>
    <h2>Admin Girişi</h2>
    <?php if (isset($hata)) echo "<p class='error'>$hata</p>"; ?>
    <form method="post">
        <input type="email" name="eposta" placeholder="E-posta" required>
        <input type="text" name="isim" placeholder="İsim" required>
        <input type="submit" value="Giriş Yap">
    </form>
<?php else: ?>
    <h2>Hoş geldin, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h2>
    <p>Admin paneline başarıyla giriş yaptınız.</p>
    <div class="logout">
        <a href="?cikis=1">Çıkış Yap</a>
    </div>
<?php endif; ?>
</div>

</body>
</html>
