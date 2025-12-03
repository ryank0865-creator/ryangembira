<?php
require_once __DIR__ . '/../../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../../login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; $capacity = intval($_POST['capacity']);
    $pdo->prepare('INSERT INTO buses (name, capacity) VALUES (?, ?)')->execute([$name,$capacity]);
}
header('Location: ../data_bus.php');
