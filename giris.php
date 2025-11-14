<?php
session_start();
include 'config.php';

$hata = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mail = trim($_POST['mail']);
    $sifre = trim($_POST['sifre']);

    if ($mail === "elif.erdogan367@gmail.com" && $sifre === "elferd1593.") {
        $_SESSION['mail'] = $mail;
        header("Location: admin.php");
        exit();
    }

    // Diğer kullanıcılar için veritabanı kontrolü
    $stmt = $conn->prepare("SELECT mail FROM misafirler WHERE mail = ? AND sifre = ?");
    $stmt->bind_param("ss", $mail, $sifre);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['mail'] = $mail;
        header("Location: index.php");
        exit();
    } else {
        $hata = "Geçersiz e-posta veya şifre!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f4;
            padding: 2rem;
        }

        .form-container {
            background: white;
            max-width: 400px;
            margin: auto;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #2a5298;
        }

        input[type=email],
        input[type=password] {
            width: 100%;
            padding: 0.7rem;
            margin: 1rem 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #2a5298;
            color: white;
            padding: 0.7rem;
            width: 100%;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .hata {
            color: red;
            text-align: center;
            margin-top: 1rem;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Giriş Yap</h2>
        <form method="POST">
            <input type="email" name="mail" placeholder="E-posta" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit">Giriş</button>
            <br><br>
            <a href="misafir_kayıt.php"> <button type="button">hesabın yokmu kayıt ol</button></a>
        </form>
        <?php if ($hata): ?>
            <div class="hata"><?php echo $hata; ?></div>
        <?php endif; ?>
    </div>
</body>

</html>