<?php
require_once __DIR__ . '/../backend/config.php';
if (!is_logged_in() || !is_admin()) { 
    header('Location: ../login.php'); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    // Validasi status
    $allowed = ['pending','paid','batalkan'];
    if(!in_array($status, $allowed)) {
        die("Status tidak valid.");
    }

    // Update status
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);

    header("Location: data_pemesanan.php");
    exit;
}
