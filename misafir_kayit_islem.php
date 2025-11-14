<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $mail = $_POST["mail"];
    $yas = intval($_POST["yas"]);
    $sifre = $_POST["sifre"];
    $meslek_adi = $_POST["meslek_id"]; // dikkat: burada meslek adı geliyor!

    // 1. misafirler tablosuna ekle
    $stmt = $conn->prepare("INSERT INTO misafirler (mail, ad, soyad, yas, sifre, meslek_adi) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $mail, $ad, $soyad, $yas, $sifre, $meslek_adi);

    if ($stmt->execute()) {
        // 2. İlgi alanlarını da ekle
        if (isset($_POST["ilgialani"]) && is_array($_POST["ilgialani"])) {
            $ilgi_stmt = $conn->prepare("INSERT INTO misafir_ilgi (mail, ilgi_id) VALUES (?, ?)");
            foreach ($_POST["ilgialani"] as $ilgi_id) {
                $ilgi_id = intval($ilgi_id);
                $ilgi_stmt->bind_param("si", $mail, $ilgi_id);
                $ilgi_stmt->execute();
            }
        }

        // 3. Başarılı kayıt sonrası giriş ekranına yönlendir
        header("Location: giris.php?basari=1");
        exit();
    } else {
        echo "Kayıt başarısız: " . $stmt->error;
    }
}
?>
