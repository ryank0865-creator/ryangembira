<?php
require_once __DIR__ . '/../../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../../login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_id = intval($_POST['bus_id']);
    $origin = $_POST['origin']; $destination = $_POST['destination'];
    $depart = $_POST['depart_datetime']; $price = floatval($_POST['price']);
    $pdo->prepare('INSERT INTO schedules (bus_id, origin, destination, depart_datetime, price) VALUES (?, ?, ?, ?, ?)')->execute([$bus_id,$origin,$destination,$depart,$price]);
}
header('Location: ../data_jadwal.php');
