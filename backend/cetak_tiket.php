<?php
require_once __DIR__ . '/config.php';
$id = intval($_GET['booking_id'] ?? 0);
$stmt = $pdo->prepare('SELECT b.*, u.username, s.origin, s.destination, s.depart_datetime FROM bookings b JOIN users u ON u.id=b.user_id JOIN schedules s ON s.id=b.schedule_id WHERE b.id = ? LIMIT 1');
$stmt->execute([$id]);
$b = $stmt->fetch();
if (!$b) die('Booking not found');

header('Content-Type: application/pdf');
// For simplicity we'll output plain text with PDF header — in production use TCPDF/FPDF to generate PDF.
echo "Booking ID: {$b['id']}\nUser: {$b['username']}\nRute: {$b['origin']} → {$b['destination']}\nBerangkat: {$b['depart_datetime']}\nStatus: {$b['status']}";
exit;
