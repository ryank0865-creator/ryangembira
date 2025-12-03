<?php
require_once 'backend/config.php';
if(!is_logged_in()) { header("Location: login.php"); exit; }

$booking_id = intval($_GET['booking_id'] ?? 0);

// ambil data booking
$stmt = $pdo->prepare("
    SELECT b.id, b.seat_number, s.price 
    FROM bookings b
    JOIN schedules s ON s.id = b.schedule_id
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking) die("Booking tidak ditemukan.");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Detil Penumpang</title>
<style>
body { font-family: Arial; background:#f4f4f4; padding:20px; }
.box {
    max-width: 500px; margin:auto; background:#fff; padding:20px;
    border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
.title { font-size:22px; font-weight:bold; margin-bottom:20px; text-align:center; }
.label { font-weight:bold; margin:8px 0 5px; display:block; }
.input {
    width:100%; padding:12px; font-size:16px;
    border:1px solid #ccc; border-radius:6px; margin-bottom:10px;
}
.checkbox { margin-top:10px; }
.btn {
    width:100%; padding:15px; background:#d63031; color:white;
    border:none; border-radius:6px; font-size:18px; cursor:pointer;
}
.btn:hover { background:#b32022; }
.total {
    font-size:18px; font-weight:bold; margin:20px 0;
    display:flex; justify-content:space-between;
}
.notice {
    background:#fff8d1; padding:10px; border-radius:5px;
    font-size:14px; margin-bottom:15px;
}
</style>
</head>
<body>

<div class="box">

    <div class="title">Detil Penumpang</div>

    <h3>Penumpang 1 • Bangku <?= $booking['seat_number'] ?></h3>

    <form action="simpan_penumpang.php" method="post">

        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">

        <label class="label">Nama</label>
        <input class="input" name="nama" required>

        <label class="label">Umur</label>
        <input class="input" name="umur" type="number" required>

        <div class="notice">
            Silahkan catat rincian tiket anda dan akan dikirim ke email & no ponsel.
        </div>

        <label class="label">Alamat Email</label>
        <input class="input" type="email" name="email" required>

        <label class="label">Telepon</label>
        <input class="input" type="tel" name="telepon" required>

        <label class="checkbox">
          <input type="checkbox" name="whatsapp" value="1"> Kirim update perjalanan via WhatsApp
        </label>

        <div class="total">
            <span>Total Jumlah:</span>
            <span>Rp <?= number_format($booking['price'],0,',','.') ?></span>
        </div>

        <button class="btn" type="submit">LANJUTKAN</button>
    </form>
</div>

</body>
</html>
