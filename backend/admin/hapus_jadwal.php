<?php
require_once __DIR__ . '/../../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if($id) $pdo->prepare('DELETE FROM schedules WHERE id = ?')->execute([$id]);
header('Location: ../data_jadwal.php');
