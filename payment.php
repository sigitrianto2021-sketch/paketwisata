<?php
include 'config.php';

// --- Ambil ID booking dari URL
$booking_id = $_GET['booking_id'] ?? null;

// --- Cek apakah ID valid
if (!$booking_id) {
    echo "<script>alert('ID booking tidak ditemukan!'); window.location='history.php';</script>";
    exit;
}

// --- Ambil data booking
$sql = "SELECT * FROM bookings WHERE id = '$booking_id'";
$result = $conn->query($sql);
$booking = $result->fetch_assoc();

if (!$booking) {
    echo "<script>alert('Data booking tidak ditemukan!'); window.location='history.php';</script>";
    exit;
}

// --- Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode = $_POST['metode'];
    $rekening = $_POST['rekening'];
    $bukti = '';

    // Upload bukti pembayaran
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES['bukti']['name']);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)) {
            $bukti = $targetFile;
        }
    }

    // Update status pembayaran di database
    $update = $conn->prepare("UPDATE bookings SET status='paid' WHERE id=?");
    $update->bind_param("i", $booking_id);
    if ($update->execute()) {
        echo "<script>alert('Pembayaran berhasil!'); window.location='history.php';</script>";
    } else {
        echo "Gagal memperbarui status pembayaran.";
    }
    $update->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran - TravelXplore</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #023e8a, #0077b6);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      color: #333;
    }

    .card {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      width: 400px;
      text-align: center;
    }

    h2 {
      color: #0077b6;
      margin-bottom: 15px;
    }

    p {
      margin: 8px 0;
      font-size: 14px;
      color: #333;
    }

    form {
      margin-top: 20px;
      text-align: left;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    button {
      background: #00b4d8;
      color: white;
      border: none;
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
    }

    button:hover {
      background: #0096c7;
    }

    a {
      color: #0077b6;
      text-decoration: none;
      font-weight: 500;
      display: block;
      margin-top: 15px;
    }

    a:hover {
      text-decoration: underline;
    }

    .info {
      background: #f1f9ff;
      padding: 10px;
      border-radius: 8px;
      font-size: 13px;
      margin-bottom: 15px;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Pembayaran</h2>

    <p><strong>Nama:</strong> <?= htmlspecialchars($booking['nama']); ?></p>
    <p><strong>Paket:</strong> <?= htmlspecialchars($booking['paket']); ?></p>
    <p><strong>Tanggal:</strong> <?= htmlspecialchars($booking['tanggal']); ?></p>

    <div class="info">
      Silakan lakukan pembayaran ke rekening berikut:<br>
      <b>BCA 1234567890 a.n TravelXplore</b><br>
      atau<br>
      <b>BRI 0987654321 a.n TravelXplore</b>
    </div>

    <form method="POST" enctype="multipart/form-data">
      <label for="metode">Metode Pembayaran:</label>
      <select name="metode" id="metode" required>
        <option value="">-- Pilih Metode --</option>
        <option value="BCA">Transfer BCA</option>
        <option value="BRI">Transfer BRI</option>
        <option value="Mandiri">Transfer Mandiri</option>
        <option value="E-Wallet">E-Wallet (Dana/OVO/Gopay)</option>
      </select>

      <label for="rekening">Nomor Rekening / E-Wallet Anda:</label>
      <input type="text" name="rekening" id="rekening" required>

      <label for="bukti">Upload Bukti Pembayaran:</label>
      <input type="file" name="bukti" id="bukti" accept="image/*" required>

      <button type="submit">Konfirmasi Pembayaran</button>
    </form>

    <a href="history.php">← Kembali ke Riwayat</a>
  </div>
</body>
</html>
