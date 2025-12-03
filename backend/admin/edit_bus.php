<?php
require_once __DIR__ . '/../../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../../login.php'); exit; }
// implement edit logic as needed
header('Location: ../data_bus.php');
