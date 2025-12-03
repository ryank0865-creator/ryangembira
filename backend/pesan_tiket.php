<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../index.php'); exit; }
if (!is_logged_in()){ header('Location: ../login.php'); exit; }

$schedule_id = intval($_POST['schedule_id']);
$seat = trim($_POST['seat'] ?? null);
$stmt = $pdo->prepare('INSERT INTO bookings (user_id, schedule_id, seat_number) VALUES (?, ?, ?)');
$stmt->execute([$_SESSION['user_id'], $schedule_id, $seat]);
$booking_id = $pdo->lastInsertId();
header('Location: ../pembayaran.php?booking_id='.$booking_id);
exit;
