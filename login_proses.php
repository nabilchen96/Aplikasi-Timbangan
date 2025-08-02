<?php
session_start();
$db = new PDO('sqlite:timbangan.db');

$email = $_POST['email'];
$password = md5($_POST['password']); // hash juga saat login

$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && $user['password'] === $password) {
    $_SESSION['user'] = $user;
    header("Location: /pembaca_data/timbang/index.php");
    exit;
} else {
    $_SESSION['error'] = "Email atau password salah";
    header("Location: index.php");
    exit;
}

