<?php
require_once __DIR__ . '/config.php';

// ===============================
// REGISTER
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['action']) 
    && $_POST['action'] === 'register') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);

    if ($username === '' || $password === '') {
        $_SESSION['error'] = 'Username dan password wajib diisi.';
        header('Location: ../register.php'); 
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (username, password, name, role) VALUES (?, ?, ?, "user")');

    try {
        $stmt->execute([$username, $hash, $name]);
        $_SESSION['success'] = 'Registrasi berhasil. Silakan login.';
        header('Location: ../login.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal registrasi: ' . $e->getMessage();
        header('Location: ../register.php');
        exit;
    }
}



// ===============================
// LOGIN
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['action']) 
    && $_POST['action'] === 'login') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        // SET SESSION
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'];
        $_SESSION['role']     = $user['role'];

        // ========== ARAHKAN BERDASARKAN ROLE ==========

        if ($user['role'] === 'admin') {
            header('Location: ../admin/dashboard.php');
        } else {
            header('Location: ../index.php');
        }
        exit;

    } else {
        $_SESSION['error'] = 'Username atau password salah.';
        header('Location: ../login.php');
        exit;
    }
}
