<?php 
require_once 'backend/config.php'; 
if (is_logged_in()) header('Location: index.php');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
  /* Reset dasar */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  body {
    background: linear-gradient(135deg, #1a1a1a, #450000);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  .login-container {
    background: #1c1c1c;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(255, 0, 0, 0.3);
    width: 100%;
    max-width: 400px;
    text-align: center;
    color: #fff;
  }

  .login-container h2 {
    margin-bottom: 25px;
    color: #ff4d4d;
    font-size: 28px;
  }

  .login-container label {
    display: block;
    text-align: left;
    margin-bottom: 10px;
    color: #ff9999;
    font-weight: 500;
  }

  .login-container input[type="text"],
  .login-container input[type="password"] {
    width: 100%;
    padding: 10px 15px;
    margin-bottom: 20px;
    border: 1px solid #ff4d4d;
    border-radius: 8px;
    font-size: 16px;
    background-color: #2b2b2b;
    color: #fff;
    transition: 0.3s;
  }

  .login-container input[type="text"]:focus,
  .login-container input[type="password"]:focus {
    border-color: #ff1a1a;
    outline: none;
    box-shadow: 0 0 8px rgba(255, 0, 0, 0.7);
  }

  .login-container button {
    width: 100%;
    padding: 12px;
    background-color: #ff1a1a;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 18px;
    cursor: pointer;
    transition: 0.3s;
  }

  .login-container button:hover {
    background-color: #cc0000;
  }

  .login-container p {
    margin-top: 15px;
    font-size: 14px;
    color: #ff9999;
  }

  .login-container a {
    color: #ff4d4d;
    text-decoration: none;
    font-weight: 500;
  }

  .login-container a:hover {
    text-decoration: underline;
  }

  .error {
    background-color: #330000;
    color: #ff4d4d;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ff4d4d;
    border-radius: 6px;
  }

  .success {
    background-color: #003300;
    color: #00ff00;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #00ff00;
    border-radius: 6px;
  }
</style>
</head>
<body>
  <div class="login-container">
    <h2>Login</h2>
    <?php if(!empty($_SESSION['error'])){ echo '<p class="error">'.$_SESSION['error'].'</p>'; unset($_SESSION['error']); } ?>
    <?php if(!empty($_SESSION['success'])){ echo '<p class="success">'.$_SESSION['success'].'</p>'; unset($_SESSION['success']); } ?>
    <form method="post" action="backend/auth.php">
      <input type="hidden" name="action" value="login">
      <label>Username:</label>
      <input name="username" type="text" required>
      <label>Password:</label>
      <input type="password" name="password" required>
      <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Register</a></p>
  </div>
</body>
</html>
