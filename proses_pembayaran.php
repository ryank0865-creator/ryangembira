<?php
require_once 'backend/config.php';
if(!is_logged_in()) { header("Location: login.php"); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = intval($_POST['booking_id'] ?? 0);
    $method = $_POST['method'] ?? 'Unknown';

    // ambil harga booking
    $stmt = $pdo->prepare("SELECT b.id, s.price FROM bookings b JOIN schedules s ON s.id = b.schedule_id WHERE b.id=?");
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch();
    if(!$booking) { die("Booking tidak ditemukan"); }

    // insert pembayaran
    $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, method, paid_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$booking_id, $booking['price'], $method]);

    // update status booking
    $stmt = $pdo->prepare("UPDATE bookings SET status='paid' WHERE id=?");
    $stmt->execute([$booking_id]);

    // redirect ke tiket
    header("Location: tiket_saya.php");
    exit;
} else {
    die("Akses tidak valid");
}
?>
