  <?php
  require_once 'backend/config.php';
  if (!is_logged_in()) { 
      header('Location: login.php'); 
      exit; 
  }

  // --- Ambil kursi terpilih dari session ---
  if(!isset($_SESSION['selected_seat'])) {
      die('Tidak ada kursi yang dipilih.');
  }

  $seat_info = $_SESSION['selected_seat'];
  $schedule_id = $seat_info['schedule_id'];
  $seat = $seat_info['seat'];

  // --- Ambil info jadwal ---
  $stmt = $pdo->prepare("SELECT * FROM schedules WHERE id = ?");
  $stmt->execute([$schedule_id]);
  $schedule = $stmt->fetch();
  if (!$schedule) die("Jadwal tidak ditemukan");

  $price = $schedule['price'];
  $origin = $schedule['origin'];
  $destination = $schedule['destination'];
  $depart_datetime = $schedule['depart_datetime'];

  // --- Metode pembayaran ---
  $methods = ['QRIS','DANA','GoPay','OVO','BRI'];

  // --- Proses form submission ---
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // 1. Insert booking
  $stmt = $pdo->prepare('INSERT INTO bookings (user_id, schedule_id, seat_number, passenger_name, passenger_age, email, phone, whatsapp) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
  $stmt->execute([
      $_SESSION['user_id'],
      $schedule_id,
      $seat,
      $_POST['nama'],
      $_POST['umur'],
      $_POST['email'],
      $_POST['telepon'],
      $_POST['whatsapp'] ?? 0
  ]);

      $booking_id = $pdo->lastInsertId();
$uploadDir = 'uploads/bukti_pembayaran/';
$buktiPath = null;

if(isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['bukti_pembayaran']['tmp_name'];
    $fileName = time() . '_' . basename($_FILES['bukti_pembayaran']['name']);
    $destPath = $uploadDir . $fileName;

    if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    if(move_uploaded_file($fileTmpPath, $destPath)) {
        $buktiPath = $destPath;
    } else {
        die("Gagal mengunggah bukti pembayaran.");
    }
} else {
    die("Bukti pembayaran wajib diunggah.");
}

      // 2. Insert pembayaran
      $amount = floatval($_POST['amount']);
$stmt = $pdo->prepare('INSERT INTO payments (booking_id, amount, paid_at, method, bukti_pembayaran) VALUES (?, ?, NOW(), ?, ?)');
$stmt->execute([$booking_id, $amount, $_POST['method'], $buktiPath]);

      // 3. Hapus session kursi terpilih
      unset($_SESSION['selected_seat']);

      $_SESSION['success'] = 'Pembayaran berhasil. Tiket Anda telah dibuat.';
      header('Location: tiket_saya.php');
      exit;
  }
  ?>

  <!doctype html>
  <html>
  <head>
  <meta charset="utf-8">
  <title>Booking & Pembayaran</title>
  <style>
  body { font-family: Arial; background:#f4f6f9; padding:40px; }
  .box { max-width:500px; margin:auto; background:#fff; padding:25px; border-radius:12px; box-shadow:0 6px 16px rgba(0,0,0,0.15); }
  .title { font-size:22px; font-weight:bold; margin-bottom:20px; text-align:center; }
  .section { margin-bottom:25px; }
  .line { height:1px; background:#e5e5e5; margin:20px 0; }
  .row { display:flex; justify-content:space-between; align-items:flex-start; }
  .time { font-size:20px; font-weight:bold; }
  .point-title { font-weight:bold; font-size:17px; }
  .btn { width:100%; padding:15px; background:#d63031; color:#fff; border:none; font-size:16px; font-weight:bold; border-radius:6px; cursor:pointer; margin-top:25px; }
  .btn:hover { background:#c02727; }
  .amount-input, .input, select { width:100%; padding:12px; font-size:16px; border:1px solid #ccc; border-radius:6px; margin-bottom:10px; }
  .checkbox { margin-top:10px; }
  .qr img { max-width:250px; border:1px solid #ccc; padding:10px; border-radius:6px; margin-top:20px; }
  .notice { background:#fff8d1; padding:10px; border-radius:5px; font-size:14px; margin-bottom:15px; }
  </style>
  </head>
  <body>

  <div class="box">
      <div class="title">Detail Perjalanan & Pembayaran</div>

      <!-- Detail perjalanan -->
      <div class="section">
          <div class="row">
              <div>
                  <div class="point-title"><?= htmlspecialchars($origin) ?></div>
                  <div style="opacity:0.7; font-size:14px;">Titik Keberangkatan</div>
              </div>
              <div class="time"><?= date("H:i", strtotime($depart_datetime)) ?></div>
          </div>

          <div class="line"></div>

          <div class="row">
              <div>
                  <div class="point-title"><?= htmlspecialchars($destination) ?></div>
                  <div style="opacity:0.7; font-size:14px;">Titik Tujuan</div>
              </div>
              <div class="time">—</div>
          </div>
      </div>

      <div class="section">
          <strong>Nomor Kursi</strong>
          <div style="font-size:20px; margin-top:6px;"><?= htmlspecialchars($seat) ?></div>
      </div>

      <div class="line"></div>

      <div class="section">
          <strong>Detail Harga</strong>
          <div class="row" style="margin-top:10px;">
              <span>Total</span>
              <strong>Rp <?= number_format($price, 0, ',', '.') ?></strong>
          </div>
      </div>

      <!-- Form booking + pembayaran -->
 <form method="post" enctype="multipart/form-data">

          <input type="hidden" name="amount" value="<?= htmlspecialchars($price) ?>">

          <label><b>Nama Penumpang</b></label>
          <input class="input" name="nama" required>

          <label><b>Umur</b></label>
          <input class="input" name="umur" type="number" required>

          <label><b>Email</b></label>
          <input class="input" type="email" name="email" required>

          <label><b>Telepon</b></label>
          <input class="input" type="tel" name="telepon" required>

          <label class="checkbox">
              <input type="checkbox" name="whatsapp" value="1"> Kirim update perjalanan via WhatsApp
          </label>

<label><b>Metode Pembayaran</b></label>
<select name="method" required>
    <option value="">-- Pilih Metode --</option>
    <?php foreach($methods as $m): ?>
        <option value="<?= $m ?>"><?= $m ?></option>
    <?php endforeach; ?>
</select>

<div class="qr" id="qrCodeContainer" style="display:none;">
    <p>Scan QR untuk membayar</p>
    <img id="qrCode" src="" alt="QR Code">
</div>

<!-- Bukti pembayaran -->
<label><b>Upload Bukti Pembayaran</b></label>
<input type="file" name="bukti_pembayaran" accept="image/*" class="input" required>
<small style="opacity:0.7;">Format: JPG/PNG. Maks 5MB.</small>


          <button class="btn" type="submit">Selesaikan Pembayaran & Simpan Data</button>
      </form>
  </div>

  <script>
  // Tampilkan QR secara live berdasarkan metode yang dipilih
  const methodSelect = document.querySelector('select[name="method"]');
  const qrContainer = document.getElementById('qrCodeContainer');
  const qrImg = document.getElementById('qrCode');

  methodSelect.addEventListener('change', function() {
      if(this.value) {
          qrContainer.style.display = 'block';
          qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(this.value + '-temp');
      } else {
          qrContainer.style.display = 'none';
      }
  });
  </script>

  </body>
  </html>
