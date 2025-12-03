<?php
require_once 'backend/config.php';
$stmt = $pdo->query('SELECT s.*, b.name as bus_name FROM schedules s JOIN buses b ON b.id = s.bus_id ORDER BY depart_datetime ASC');
$schedules = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Jadwal</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
  <h2>Jadwal Keberangkatan</h2>
  <table border="1">
    <tr><th>Bus</th><th>Asal</th><th>Tujuan</th><th>Berangkat</th><th>Harga</th><th>Aksi</th></tr>
    <?php foreach($schedules as $s): ?>
      <tr>
        <td><?php echo htmlspecialchars($s['bus_name']); ?></td>
        <td><?php echo htmlspecialchars($s['origin']); ?></td>
        <td><?php echo htmlspecialchars($s['destination']); ?></td>
        <td><?php echo htmlspecialchars($s['depart_datetime']); ?></td>
        <td>Rp <?php echo number_format($s['price'],0,',','.'); ?></td>
        <td>
          <?php if(is_logged_in()): ?>
            <a href="pesan.php?schedule_id=<?php echo $s['id']; ?>">Pesan</a>
          <?php else: ?>
            <a href="login.php">Login untuk pesan</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
