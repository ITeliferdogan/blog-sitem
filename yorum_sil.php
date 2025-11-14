<?php
session_start();
if (!isset($_SESSION['mail']) || $_SESSION['mail'] !== 'elif.erdogan367@gmail.com') {
    header('Location: giris.php');
    exit();
}

include 'config.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM yorumlar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: admin.php");
exit();
