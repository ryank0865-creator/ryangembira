<?php
require_once __DIR__ . '/../backend/config.php';
if (!is_logged_in() || !is_admin()) { 
    header('Location: ../login.php'); 
    exit; 
}

// Ambil semua booking beserta info user, jadwal, dan pembayaran
$bookings = $pdo->query("
    SELECT 
        b.*, 
        u.username, 
        s.origin, s.destination, 
        p.method, p.bukti_pembayaran
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN schedules s ON s.id = b.schedule_id
    LEFT JOIN payments p ON p.booking_id = b.id
    ORDER BY b.created_at DESC
")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Data Pemesanan</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
th { background: #f0f0f0; }
img { max-width: 120px; }
button { padding: 5px 10px; margin:2px; cursor:pointer; }
.paid { color: green; font-weight: bold; }
.pending { color: orange; font-weight: bold; }
.canceled { color: red; font-weight: bold; }
</style>
</head>
<body>
<h2>Data Pemesanan</h2>
<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Nama Penumpang</th>
    <th>Umur</th>
    <th>Email</th>
    <th>Telepon</th>
    <th>Rute</th>
    <th>Status</th>
    <th>Metode</th>
    <th>Bukti Pembayaran</th>
    <th>Waktu</th>
    <th>Aksi</th>
</tr>
<?php foreach($bookings as $b): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= htmlspecialchars($b['username']) ?></td>
    <td><?= htmlspecialchars($b['passenger_name']) ?></td>
    <td><?= htmlspecialchars($b['passenger_age']) ?></td>
    <td><?= htmlspecialchars($b['email']) ?></td>
    <td><?= htmlspecialchars($b['phone']) ?></td>
    <td><?= htmlspecialchars($b['origin'].' → '.$b['destination']) ?></td>
    <td class="<?= $b['status'] ?>"><?= $b['status'] ?></td>
    <td><?= htmlspecialchars($b['method'] ?? '-') ?></td>
    <td>
        <?php if(!empty($b['bukti_pembayaran']) && file_exists('../'.$b['bukti_pembayaran'])): ?>
            <a href="../<?= $b['bukti_pembayaran'] ?>" target="_blank">
                <img src="../<?= $b['bukti_pembayaran'] ?>" alt="Bukti">
            </a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td><?= $b['created_at'] ?></td>
    <td>
        <?php if($b['status'] !== 'paid'): ?>
        <form action="update_status.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $b['id'] ?>">
            <input type="hidden" name="status" value="paid">
            <button type="submit">Verifikasi</button>
        </form>
        <?php endif; ?>
        <?php if($b['status'] !== 'batalkan'): ?>
        <form action="update_status.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $b['id'] ?>">
            <input type="hidden" name="status" value="batalkan">
            <button type="submit">Batalkan</button>
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
<p><a href="dashboard.php">Back</a></p>
</body>
</html>
