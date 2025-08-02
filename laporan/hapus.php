<?php
session_start();
include '../db.php';

$id = $_POST['id'] ?? null;
$password = $_POST['password'] ?? null;

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

$stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
$stmt->execute([$id_user]);
$hash = $stmt->fetchColumn();

if (!$hash || md5($password) !== $hash) {
    $_SESSION['error'] = "Password salah. Data tidak dihapus.";
    header("Location: index.php");
    exit;
}

// Ambil data yang akan dihapus
$stmt = $db->prepare("SELECT * FROM penimbangan WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    $_SESSION['error'] = "Data tidak ditemukan.";
    header("Location: index.php");
    exit;
}

// Simpan log
$dataJson = json_encode($data, JSON_UNESCAPED_UNICODE);
$stmt = $db->prepare("INSERT INTO hapus_penimbangan (id_user, data_dihapus) VALUES (?, ?)");
$stmt->execute([$id_user, $dataJson]);

// Hapus data
$stmt = $db->prepare("DELETE FROM penimbangan WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['success'] = "Data berhasil dihapus.";
header("Location: index.php");
exit;
