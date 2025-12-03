<?php
require_once __DIR__ . '/../backend/config.php';
if (!is_logged_in() || !is_admin()) { header('Location: ../login.php'); exit; }

$users = $pdo->query('SELECT id, username, name, role, created_at FROM users')->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Pengguna</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body>
  <h2>Data Pengguna</h2>
  <table border="1">
    <tr><th>ID</th><th>Username</th><th>Nama</th><th>Role</th><th>Terdaftar</th></tr>
    <?php foreach($users as $u): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['username']); ?></td>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td><?php echo $u['role']; ?></td>
        <td><?php echo $u['created_at']; ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="dashboard.php">Back</a></p>
</body>
</html>
