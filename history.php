<?php
include 'config.php';

// Fungsi untuk mencari data booking
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM bookings";
if (!empty($search)) {
    $query .= " WHERE nama LIKE '%$search%' OR email LIKE '%$search%' OR paket LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Booking - TravelXplore</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #023e8a, #0077b6);
      color: #333;
      margin: 0;
      padding: 0;
      min-height: 100vh;
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      padding: 30px 40px;
    }

    h1 {
      text-align: center;
      color: #0077b6;
      margin-bottom: 30px;
    }

    .search-bar {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 20px;
    }

    .search-bar input[type="text"] {
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      width: 250px;
      font-size: 14px;
    }

    .search-bar button {
      margin-left: 10px;
      background-color: #0077b6;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    .search-bar button:hover {
      background-color: #005f8f;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 10px;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
      font-size: 14px;
    }

    th {
      background-color: #0077b6;
      color: white;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    tr:nth-child(even) {
      background-color: #f8f9fa;
    }

    tr:hover {
      background-color: #e3f2fd;
      transition: 0.3s;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s;
      display: inline-block;
    }

    .btn-pay {
      background: #00b4d8;
      color: white;
    }

    .btn-pay:hover {
      background: #0096c7;
    }

    .btn-done {
      background: #2a9d8f;
      color: white;
    }

    .btn-done:hover {
      background: #21867a;
    }

    .status {
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 8px;
      display: inline-block;
    }

    .status.waiting {
      background-color: #ffcc00;
      color: #000;
    }

    .status.paid {
      background-color: #2a9d8f;
      color: white;
    }

    .empty {
      text-align: center;
      font-size: 16px;
      color: #666;
      padding: 25px 0;
    }

    @media (max-width: 768px) {
      .container {
        width: 90%;
        padding: 20px;
      }

      table {
        font-size: 12px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Riwayat Booking</h1>

    <div class="search-bar">
      <form method="GET" action="">
        <input type="text" name="search" placeholder="Cari nama, email, atau paket..." value="<?= htmlspecialchars($search); ?>">
        <button type="submit">Cari</button>
      </form>
    </div>

    <?php if ($result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Paket</th>
            <th>Tempat</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']); ?></td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><?= htmlspecialchars($row['email']); ?></td>
              <td><?= htmlspecialchars($row['paket']); ?></td>
              <td><?= htmlspecialchars($row['tempat']); ?></td>
              <td><?= htmlspecialchars($row['tanggal']); ?></td>
              <td>
                <?php if (!empty($row['status']) && $row['status'] === 'paid'): ?>
                  <span class="status paid">Sudah Bayar</span>
                <?php else: ?>
                  <span class="status waiting">Menunggu</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (empty($row['status']) || $row['status'] !== 'paid'): ?>
                  <a href="payment.php?booking_id=<?= $row['id']; ?>" class="btn btn-pay">Bayar</a>
                <?php else: ?>
                  <span class="btn btn-done">Lunas</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="empty">Belum ada data booking ditemukan.</p>
    <?php endif; ?>
  </div>
</body>
</html>
