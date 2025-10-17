<?php
session_start();
include 'db.php';

// Cek login
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Ambil data booking
$result = $conn->query("SELECT * FROM bookings ORDER BY booking_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar" style="justify-content:space-between;padding:1rem 5%;">
  <h2 style="color:#00f5d4;">Admin Dashboard</h2>
  <a href="logout.php" class="btn">Logout</a>
</header>

<section class="packages">
  <h2>Daftar Booking</h2>
  <div style="overflow-x:auto;">
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; background:#1c1c2b; color:white; border-radius:10px;">
      <thead>
        <tr style="background:#00f5d4; color:#0f0f1a;">
          <th>ID</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Telepon</th>
          <th>Paket</th>
          <th>Pesan</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['phone']); ?></td>
            <td><?= htmlspecialchars($row['package']); ?></td>
            <td><?= htmlspecialchars($row['message']); ?></td>
            <td><?= $row['booking_date']; ?></td>
            <td><?= !empty($row['tanggal']) ? htmlspecialchars($row['tanggal']) : 'Belum dipilih'; ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
</body>
</html>
