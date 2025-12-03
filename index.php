<?php require_once 'backend/config.php'; ?>

<?php
// Ambil semua bus beserta jadwalnya (INNER JOIN schedules)
$sql = "SELECT b.id as bus_id, b.name, b.capacity, b.image, 
               s.id as schedule_id, s.origin, s.destination, s.depart_datetime, s.price
        FROM buses b
        LEFT JOIN schedules s ON s.bus_id = b.id
        ORDER BY b.id ASC, s.depart_datetime ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$buses_schedules = $stmt->fetchAll();
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ticket Bus - Home</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Arial', sans-serif; }
  body { background-color: #1a1a1a; color: #fff; }
  header { background-color: #ff1a1a; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
  header h1 { font-size: 24px; }
  nav a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; transition: color 0.3s; }
  nav a:hover { color: #ff9999; }
  main { padding: 30px; }
  main h2 { font-size: 28px; margin-bottom: 10px; color: #ff4d4d; }
  main p { margin-bottom: 20px; color: #ccc; }
  h3 { margin-bottom: 15px; font-size: 24px; color: #ff1a1a; }
  .bus-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
  .bus-item { background-color: #2b2b2b; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(255,0,0,0.2); transition: transform 0.3s, box-shadow 0.3s; text-align: center; padding-bottom: 15px; }
  .bus-item:hover { transform: translateY(-5px); box-shadow: 0 8px 16px rgba(255,0,0,0.4); }
  .bus-item img { width: 100%; height: 180px; object-fit: cover; display: block; }
  .bus-item h4 { margin: 10px 0 5px; font-size: 20px; color: #ff4d4d; }
  .bus-item p { font-size: 14px; color: #ccc; margin-bottom: 5px; }
  .bus-item button { padding: 10px 15px; background-color: #ff1a1a; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: background-color 0.3s; }
  .bus-item button:hover { background-color: #cc0000; }
  @media (max-width: 600px) { header { flex-direction: column; align-items: flex-start; } nav { margin-top: 10px; } }
</style>
</head>
<body>
<header>
  <h1>Ticket Bus</h1>
  <nav>
    <a href="index.php">Home</a>
    <!-- <a href="jadwal.php">Jadwal</a> -->
    <?php if(is_logged_in()): ?>
      <a href="tiket_saya.php">Tiket Saya</a>
      <a href="backend/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
      <?php if(is_admin()): ?><a href="admin/dashboard.php">Admin</a><?php endif; ?>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>

<main>
<h2>Selamat datang di sistem pemesanan tiket bus</h2>
<p>Berikut adalah semua bus beserta jadwal yang tersedia.</p>

<?php if($buses_schedules): ?>
  <h3>Daftar Bus & Jadwal</h3>
  <div class="bus-list">
    <?php foreach($buses_schedules as $item): ?>
      <div class="bus-item">
        <?php if($item['image']): ?>
          <img src="assets/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
        <?php else: ?>
          <img src="assets/images/no-image.png" alt="No Image">
        <?php endif; ?>
        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
        <p>Kapasitas: <?php echo htmlspecialchars($item['capacity']); ?> kursi</p>

<?php if($item['schedule_id']): ?>
  <p><?php echo htmlspecialchars($item['origin'] . ' → ' . $item['destination']); ?></p>
  <p>Tanggal & Waktu: <?php echo date('d M Y H:i', strtotime($item['depart_datetime'])); ?></p>
  <p>Harga: Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
  <form method="get" action="pesan.php">
    <input type="hidden" name="schedule_id" value="<?= $item['schedule_id'] ?>">
    <button type="submit">Pesan Sekarang</button>
  </form>
<?php else: ?>
  <p>Belum ada jadwal tersedia</p>
<?php endif; ?>

      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p>Maaf, belum ada data bus yang tersedia.</p>
<?php endif; ?>

</main>
</body>
</html>
