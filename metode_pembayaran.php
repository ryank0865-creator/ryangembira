<?php
require_once 'backend/config.php';
if(!is_logged_in()) { header("Location: login.php"); exit; }

$booking_id = intval($_GET['booking_id'] ?? 0);

// ambil data booking
$stmt = $pdo->prepare("
    SELECT b.id, s.price 
    FROM bookings b
    JOIN schedules s ON s.id = b.schedule_id
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking) die("Booking tidak ditemukan");

// metode pembayaran
$methods = ['QRIS','DANA','GoPay','OVO','BRI'];

// pilih metode kalau diklik
$selected = $_GET['method'] ?? '';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Pilih Metode Pembayaran</title>
<style>
body { font-family: Arial; background:#f4f6f9; padding:40px; }
.box { max-width: 420px; margin:auto; background:#fff; padding:25px; border-radius:12px; box-shadow:0 6px 16px rgba(0,0,0,0.15); text-align:center; }
.title { font-size:22px; font-weight:bold; margin-bottom:20px; }
.method { display:flex; flex-direction:column; gap:12px; margin-top:15px; }
.method a { padding:12px; font-size:16px; border-radius:6px; cursor:pointer; background:#3498db; color:#fff; text-decoration:none; transition:0.2s; }
.method a:hover { background:#2980b9; }
.qr { margin-top:20px; }
.qr img { max-width:250px; border:1px solid #ccc; padding:10px; border-radius:6px; }
button { margin-top:20px; padding:12px 20px; font-size:16px; border:none; border-radius:6px; background:#27ae60; color:#fff; cursor:pointer; transition:0.2s; }
button:hover { background:#1e8449; }
.total { margin-top:15px; font-size:18px; font-weight:bold; }
</style>
</head>
<body>

<div class="box">
    <div class="title">Metode Pembayaran</div>
    <div class="total">Total: Rp <?= number_format($booking['price'],0,',','.') ?></div>

    <?php if(!$selected): ?>
        <div class="method">
            <?php foreach($methods as $m): ?>
                <a href="?booking_id=<?= $booking_id ?>&method=<?= $m ?>"><?= $m ?></a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="qr">
            <p>Scan QR untuk membayar menggunakan <b><?= htmlspecialchars($selected) ?></b></p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($selected.'-'.$booking_id) ?>" alt="QR Code">
        </div>
        <form method="post" action="proses_pembayaran.php">
            <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
            <input type="hidden" name="method" value="<?= $selected ?>">
            <button type="submit">Selesai Bayar</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
