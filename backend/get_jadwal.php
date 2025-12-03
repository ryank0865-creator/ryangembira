<?php
require_once __DIR__ . '/config.php';
$stmt = $pdo->query('SELECT s.*, b.name as bus_name FROM schedules s JOIN buses b ON b.id = s.bus_id ORDER BY depart_datetime ASC');
echo json_encode($stmt->fetchAll());
