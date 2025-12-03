<?php
require_once __DIR__ . '/../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tambah bus
    if (isset($_POST['add'])) {
        $name = $_POST['name'];
        $capacity = intval($_POST['capacity']);
        $image = null;

        // Proses upload gambar
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../assets/images/' . $image);
        }

        $pdo->prepare('INSERT INTO buses (name, capacity, image) VALUES (?, ?, ?)')->execute([$name, $capacity, $image]);
    }

    // Hapus bus
    if (isset($_POST['delete'])) {
        $id = intval($_POST['id']);
        // Ambil nama file gambar sebelum hapus
        $stmt = $pdo->prepare('SELECT image FROM buses WHERE id = ?');
        $stmt->execute([$id]);
        $bus = $stmt->fetch();
        if ($bus && $bus['image']) {
            @unlink(__DIR__ . '/../assets/images/' . $bus['image']);
        }
        $pdo->prepare('DELETE FROM buses WHERE id = ?')->execute([$id]);
    }

    header('Location: data_bus.php'); exit;
}

// Ambil data bus
$buses = $pdo->query('SELECT * FROM buses')->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Data Bus</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <h2>Data Bus</h2>
  <form method="post" enctype="multipart/form-data">
    <input name="name" placeholder="Nama Bus" required>
    <input name="capacity" placeholder="Kapasitas" required>
    <input type="file" name="image" accept="image/*">
    <button name="add" type="submit">Tambah</button>
  </form>

  <table border="1">
    <tr><th>ID</th><th>Nama</th><th>Kapasitas</th><th>Gambar</th><th>Aksi</th></tr>
    <?php foreach($buses as $bus): ?>
      <tr>
        <td><?php echo $bus['id']; ?></td>
        <td><?php echo htmlspecialchars($bus['name']); ?></td>
        <td><?php echo $bus['capacity']; ?></td>
        <td>
          <?php if($bus['image']): ?>
            <img src="../assets/images/<?php echo $bus['image']; ?>" width="100">
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
        <td>
          <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?php echo $bus['id']; ?>">
            <button name="delete">Hapus</button>
            <button name="edit_bus.php">edit</button>
          
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="dashboard.php">Back</a></p>
</body>
</html>
