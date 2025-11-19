<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Belum login"]);
    exit;
}

$user_id  = intval($_SESSION['user_id']);
$tanggal  = $_POST['tanggal'] ?? '';
$type     = $_POST['type'] ?? '';
$amount   = $_POST['amount'] ?? 0;
$desc     = $_POST['desc_transaksi'] ?? '';
$kategori = $_POST['kategori'] ?? '';

if (empty($tanggal) || empty($type) || empty($amount)) {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
    exit;
}

$sql = "INSERT INTO transaksi (user_id, desc_transaksi, amount, tanggal, kategori, type)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isdsss", $user_id, $desc, $amount, $tanggal, $kategori, $type);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
