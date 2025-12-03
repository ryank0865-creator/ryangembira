<?php
require_once __DIR__ . '/../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $bus_id = intval($_POST['bus_id']);
        $origin = $_POST['origin']; $destination = $_POST['destination'];
        $depart = $_POST['depart_datetime']; $price = floatval($_POST['price']);
        $pdo->prepare('INSERT INTO schedules (bus_id, origin, destination, depart_datetime, price) VALUES (?, ?, ?, ?, ?)')->execute([$bus_id,$origin,$destination,$depart,$price]);
    }
    if (isset($_POST['delete'])) {
        $id = intval($_POST['id']); $pdo->prepare('DELETE FROM schedules WHERE id = ?')->execute([$id]);
    }
    header('Location: data_jadwal.php'); exit;
}

$buses = $pdo->query('SELECT * FROM buses')->fetchAll();
$schedules = $pdo->query('SELECT s.*, b.name as bus_name FROM schedules s JOIN buses b ON b.id = s.bus_id ORDER BY depart_datetime DESC')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Data Jadwal</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body>
  <h2>Kelola Jadwal</h2>
  <form method="post">
    <select name="bus_id" required>
      <?php foreach($buses as $bus): ?><option value="<?php echo $bus['id']; ?>"><?php echo htmlspecialchars($bus['name']); ?></option><?php endforeach; ?>
    </select>
    <input name="origin" placeholder="Asal" required>
    <input name="destination" placeholder="Tujuan" required>
    <input name="depart_datetime" placeholder="YYYY-MM-DD HH:MM:SS" required>
    <input name="price" placeholder="Harga" required>
    <button name="add" type="submit">Tambah Jadwal</button>
  </form>

  <table border="1">
    <tr><th>ID</th><th>Bus</th><th>Rute</th><th>Berangkat</th><th>Harga</th><th>Aksi</th></tr>
    <?php foreach($schedules as $s): ?>
      <tr>
        <td><?php echo $s['id']; ?></td>
        <td><?php echo htmlspecialchars($s['bus_name']); ?></td>
        <td><?php echo htmlspecialchars($s['origin'].' → '.$s['destination']); ?></td>
        <td><?php echo $s['depart_datetime']; ?></td>
        <td><?php echo number_format($s['price'],0,',','.'); ?></td>
        <td>
          <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
            <button name="delete">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="dashboard.php">Back</a></p>
</body>
</html>
