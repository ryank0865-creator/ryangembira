<?php
require_once 'backend/config.php';
if(!is_logged_in()) { header("Location: login.php"); exit; }

$booking_id = intval($_POST['booking_id']);
$nama = $_POST['nama'];
$umur = intval($_POST['umur']);
$email = $_POST['email'];
$telepon = $_POST['telepon'];
$wa = isset($_POST['whatsapp']) ? 1 : 0;

// Simpan ke tabel passenger_details
$stmt = $pdo->prepare("
    INSERT INTO passenger_details (booking_id, nama, umur, email, telepon, whatsapp)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->execute([$booking_id, $nama, $umur, $email, $telepon, $wa]);

// lanjut ke pembayaran
header("Location: metode_pembayaran.php?booking_id=".$booking_id);
exit;
?>
