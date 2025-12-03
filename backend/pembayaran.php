<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = intval($_POST['booking_id']);
    $amount = floatval($_POST['amount']);
    $stmt = $pdo->prepare('INSERT INTO payments (booking_id, amount, paid_at) VALUES (?, ?, NOW())');
    $stmt->execute([$booking_id, $amount]);
    $pdo->prepare('UPDATE bookings SET status = "paid" WHERE id = ?')->execute([$booking_id]);
    $_SESSION['success'] = 'Pembayaran berhasil.';
    header('Location: ../tiket_saya.php'); exit;
}
header('Location: ../index.php');
exit;
