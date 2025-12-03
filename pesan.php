<?php
require_once 'backend/config.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

$schedule_id = intval($_GET['schedule_id'] ?? 0);

// Ambil jadwal dan info bus
$stmt = $pdo->prepare('SELECT s.*, b.name as bus_name, b.capacity FROM schedules s JOIN buses b ON b.id = s.bus_id WHERE s.id = ? LIMIT 1');
$stmt->execute([$schedule_id]);
$sch = $stmt->fetch();
if (!$sch) { die('Jadwal tidak ditemukan'); }

// Ambil kursi yang sudah dibooking
$stmt2 = $pdo->prepare("
    SELECT seat_number 
    FROM bookings 
    WHERE schedule_id = ? 
    AND status = 'paid'
");

$stmt2->execute([$schedule_id]);
$booked_seats = $stmt2->fetchAll(PDO::FETCH_COLUMN);

// Submit booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seat = trim($_POST['seat'] ?? null);
    if ($seat && in_array($seat, $booked_seats)) {
        $error = "Kursi sudah dipesan, silakan pilih kursi lain.";
    } else {
session_start();
$_SESSION['selected_seat'] = [
    'schedule_id' => $schedule_id,
    'seat' => $seat
];
header('Location: pembayaran.php');
exit;

    }
}

// Layout bus 2+2 (kiri 2, lorong, kanan 2)
$rows = ceil($sch['capacity']/4);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Pilih Kursi - <?php echo htmlspecialchars($sch['bus_name']); ?></title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f9; padding:20px; }
.container { max-width:700px; margin:auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1); }
h2 { margin-bottom:10px; }
.error { color:red; margin-bottom:10px; }
.instructions { background:#e74c3c; color:#fff; padding:10px; text-align:center; border-radius:5px; margin-bottom:20px; font-weight:bold; }

.bus-grid { display:grid; grid-template-columns: repeat(5, 50px); justify-content:center; gap:10px; }
.bus-grid .aisle { background:transparent; }
.bus-grid label { display:flex; justify-content:center; align-items:center; width:50px; height:50px; border-radius:5px; cursor:pointer; font-weight:bold; transition:0.2s; }
.bus-grid label span { display:block; width:100%; height:100%; display:flex; justify-content:center; align-items:center; border-radius:5px; }
.bus-grid input[type=radio] { display:none; }
.bus-grid input[type=radio]:checked + span { background:#28a745; color:#fff; transform:scale(1.1); }
.bus-grid .available span { background:#fff; border:1px solid #ccc; color:#333; }
.bus-grid .booked span { background:#ccc; color:#fff; cursor:not-allowed; }
.bus-grid label:hover span:not(.booked) { background:#87cefa; transform:scale(1.2); }
.legend { display:flex; gap:20px; margin-top:20px; }
.legend div { display:flex; align-items:center; gap:5px; }
.legend span { width:20px; height:20px; display:inline-block; border-radius:4px; }
button { margin-top:20px; padding:10px 20px; border:none; border-radius:5px; background:#1e90ff; color:#fff; font-weight:bold; cursor:pointer; }
button:hover { background:#0f6fdd; }
</style>
</head>
<body>
<div class="container">
  <h2><?php echo htmlspecialchars($sch['bus_name']); ?> | <?php echo htmlspecialchars($sch['origin'].' → '.$sch['destination']); ?></h2>
  <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
  <div class="instructions">Klik pilihan kursi yang tersedia kemudian lanjut ke bagian pembayaran.</div>

  <form method="post" action="pesan.php?schedule_id=<?php echo $schedule_id; ?>">
    <div class="bus-grid">
      <?php
      $seat_number = 1;
      for($r=0; $r<$rows; $r++):
          // Kiri 2 kursi
          for($c=0;$c<2;$c++):
              if($seat_number <= $sch['capacity']):
                  $is_booked = in_array($seat_number, $booked_seats);
                  echo '<label class="'.($is_booked?'booked':'available').'">';
                  if(!$is_booked) echo '<input type="radio" name="seat" value="'.$seat_number.'">';
                  echo '<span>'.$seat_number.'</span></label>';
                  $seat_number++;
              endif;
          endfor;

          // Lorong
          echo '<div class="aisle"></div>';

          // Kanan 2 kursi
          for($c=0;$c<2;$c++):
              if($seat_number <= $sch['capacity']):
                  $is_booked = in_array($seat_number, $booked_seats);
                  echo '<label class="'.($is_booked?'booked':'available').'">';
                  if(!$is_booked) echo '<input type="radio" name="seat" value="'.$seat_number.'">';
                  echo '<span>'.$seat_number.'</span></label>';
                  $seat_number++;
              endif;
          endfor;
      endfor;
      ?>
    </div>

    <div class="legend">
      <div><span style="background:#fff; border:1px solid #ccc;"></span> Tersedia</div>
      <div><span style="background:#ccc;"></span> Tidak Tersedia</div>
    </div>

    <button type="submit">Lanjut ke Pembayaran</button>
  </form>
</div>
</body>
</html>
