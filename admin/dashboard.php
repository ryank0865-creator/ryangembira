<?php
require_once __DIR__ . '/../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../login.php'); exit; }

$countUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$countBuses = $pdo->query('SELECT COUNT(*) FROM buses')->fetchColumn();
$countSchedules = $pdo->query('SELECT COUNT(*) FROM schedules')->fetchColumn();
$countBookings = $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>

<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f4f7fb;
    margin: 0;
    padding: 0;
    color: #333;
}

h2 {
    text-align: center;
    margin-top: 30px;
    font-weight: 600;
    color: #2c3e50;
}

p {
    text-align: center;
    background: #ffffff;
    padding: 15px;
    margin: 20px auto;
    width: 70%;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    font-size: 18px;
}

ul {
    list-style: none;
    padding: 0;
    width: 40%;
    margin: 25px auto;
}

ul li {
    margin: 12px 0;
}

ul li a {
    display: block;
    padding: 14px;
    font-size: 17px;
    background: #3498db;
    color: white;
    text-align: center;
    text-decoration: none;
    border-radius: 10px;
    transition: 0.25s;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

ul li a:hover {
    background: #2980b9;
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.18);
}

@media (max-width: 768px) {
    p {
        width: 90%;
    }
    ul {
        width: 80%;
    }
}
</style>

</head>
<body>

  <h2>Admin Dashboard</h2>

  <p>
    Users: <?php echo $countUsers; ?> |
    Buses: <?php echo $countBuses; ?> |
    Schedules: <?php echo $countSchedules; ?> |
    Bookings: <?php echo $countBookings; ?>
  </p>

  <ul>
    <li><a href="data_bus.php">Kelola Bus</a></li>
    <li><a href="data_jadwal.php">Kelola Jadwal</a></li>
    <li><a href="data_pemesanan.php">Lihat Pemesanan</a></li>
    <li><a href="../index.php">Back to site</a></li>
  </ul>

</body>
</html>
