<?php
session_start();

// Jika sudah login langsung ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit;
}

// Login check
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // contoh login sederhana (bisa diubah ke DB user)
    if ($username == "admin" && $password == "12345") {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<section class="booking">
  <h2>Login Admin</h2>
  <form method="POST" class="booking-form">
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" class="btn">Login</button>
  </form>
</section>
</body>
</html>
