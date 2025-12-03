<?php
require_once 'backend/config.php';
if(!is_logged_in()) { 
    header("Location: login.php"); 
    exit; 
}


// Ambil semua tiket user
$stmt = $pdo->prepare("
    SELECT b.id as booking_id, b.seat_number, b.status,
           b.passenger_name, b.passenger_age, b.email as user_email, b.created_at as booked_at,
           s.origin, s.destination, s.depart_datetime, s.price,
           p.method as payment_method, p.paid_at
    FROM bookings b
    JOIN schedules s ON s.id = b.schedule_id
    LEFT JOIN payments p ON p.booking_id = b.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$tickets = $stmt->fetchAll();
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tiket Saya</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Arial', sans-serif; }
    body { font-family: Arial; background:#f4f6f9; padding-bottom:50px; }
    header { background-color: #ff1a1a; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
    header h1 { font-size: 24px; }
    nav a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; transition: color 0.3s; }
    nav a:hover { color: #ff9999; }
    h2 { text-align:center; margin:30px 0; color:#ff1a1a; }
    .ticket { background:#fff; padding:25px; margin:20px auto; border-radius:15px; box-shadow:0 6px 18px rgba(0,0,0,0.1); max-width:500px; position:relative; }
    .ticket h3 { margin-bottom:15px; color:#ff1a1a; font-size:20px; text-align:center; }
    .info { display:flex; justify-content:space-between; margin-bottom:10px; font-size:14px; }
    .status { font-weight:bold; padding:2px 6px; border-radius:5px; color:#fff; }
    .paid { background-color: green; }
    .pending { background-color: orange; }
    .download-btn { display:block; width:100%; margin-top:15px; padding:10px; text-align:center; background:#ff1a1a; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold; transition:background 0.3s; }
    .download-btn:hover { background:#cc0000; }
</style>
</head>
<body>
<header>
    <h1>Ticket Bus</h1>
    <nav>
        <a href="index.php">Home</a>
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

<h2>Tiket Saya</h2>

<?php if(empty($tickets)): ?>
    <p style="text-align:center;">Belum ada tiket.</p>
<?php else: ?>
    <?php foreach($tickets as $t): ?>
        <div class="ticket" id="ticket-<?= $t['booking_id'] ?>">
            <h3>Booking #<?= $t['booking_id'] ?> | Kursi <?= $t['seat_number'] ?></h3>

            <div class="info"><span>Nama:</span><span><?= htmlspecialchars($t['passenger_name']) ?></span></div>
            <div class="info"><span>Usia:</span><span><?= $t['passenger_age'] ?> Tahun</span></div>
            <div class="info"><span>Email:</span><span><?= htmlspecialchars($t['user_email']) ?></span></div>
            <div class="info"><span>Tanggal Pesan:</span><span><?= date("d-m-Y H:i", strtotime($t['booked_at'])) ?></span></div>

            <div class="info"><span>Rute:</span><span><?= htmlspecialchars($t['origin'].' → '.$t['destination']) ?></span></div>
            <div class="info"><span>Berangkat:</span><span><?= date("d-m-Y H:i", strtotime($t['depart_datetime'])) ?></span></div>
            <div class="info"><span>Total:</span><span>Rp <?= number_format($t['price'],0,',','.') ?></span></div>
            <div class="info">
                <span>Status:</span>
                <span class="status <?= $t['status']=='paid'?'paid':'pending' ?>"><?= ucfirst($t['status']) ?></span>
            </div>

            <?php if($t['status']=='paid'): ?>
            <div class="info"><span>Pembayaran:</span><span><?= htmlspecialchars($t['payment_method']) ?> (<?= date("d-m-Y H:i", strtotime($t['paid_at'])) ?>)</span></div>
            <?php endif; ?>

            <button class="download-btn" onclick="downloadTicket(<?= $t['booking_id'] ?>)">Download Tiket</button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>

function downloadTicket(id) {
    const ticket = document.getElementById('ticket-' + id);

    // sembunyikan tombol sebelum capture
    const btn = ticket.querySelector('.download-btn');
    btn.style.display = 'none';

    html2canvas(ticket, { scale: 2 }).then(canvas => {
        const link = document.createElement('a');
        link.href = canvas.toDataURL("image/png");
        link.download = 'tiket_' + id + '.png';
        link.click();

        // tampilkan kembali tombol setelah capture
        btn.style.display = 'block';
    });
}

</script>

</body>
</html>
