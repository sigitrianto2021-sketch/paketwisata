<?php
include 'config.php';

$bookingData = null; // Tempat menyimpan data booking terakhir

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $paket = $_POST['paket'];
    $tempat = $_POST['tempat'];
    $tanggal = $_POST['tanggal'];

    $sql = "INSERT INTO bookings (nama, email, telepon, paket, tempat, tanggal) 
            VALUES ('$nama', '$email', '$telepon', '$paket', '$tempat', '$tanggal')";

    if ($conn->query($sql) === TRUE) {
        // Simpan data untuk preview
        $bookingData = [
            'nama' => $nama,
            'email' => $email,
            'telepon' => $telepon,
            'paket' => $paket,
            'tempat' => $tempat,
            'tanggal' => $tanggal
        ];
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Booking - TravelXplore</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #00b4d8, #0077b6);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      margin: 0;
      padding: 40px 20px;
    }

    .container {
      width: 100%;
      max-width: 450px;
    }

    .form-container, .preview-container {
      background: #ffffff;
      padding: 30px 35px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      margin-bottom: 25px;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #023e8a;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: 600;
      color: #333;
      margin-bottom: 3px;
    }

    input[type="text"],
    input[type="email"],
    input[type="date"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: 0.3s;
    }

    input:focus {
      border-color: #00b4d8;
      box-shadow: 0 0 5px rgba(0,180,216,0.3);
      outline: none;
    }

    .btn {
      background-color: #00b4d8;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
      text-align: center;
      text-decoration: none;
    }

    .btn:hover {
      background-color: #0077b6;
    }

    /* Preview */
    .preview-container h3 {
      color: #0077b6;
      margin-bottom: 15px;
      text-align: center;
    }

    .preview-box {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 15px 20px;
      border-left: 5px solid #00b4d8;
      margin-bottom: 20px;
    }

    .preview-item {
      margin-bottom: 10px;
      font-size: 15px;
      color: #333;
    }

    .preview-item strong {
      color: #0077b6;
    }

    .btn-history {
      display: block;
      width: 100%;
      background: #023e8a;
      padding: 12px;
      color: white;
      text-align: center;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }

    .btn-history:hover {
      background: #03045e;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="form-container">
      <h2>Form Booking</h2>
      <form method="POST">
        <div>
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" required>
        </div>

        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>

        <div>
          <label for="telepon">Nomor Telepon</label>
          <input type="text" id="telepon" name="telepon" required>
        </div>

        <div>
          <label for="paket">Paket</label>
          <input type="text" id="paket" name="paket" 
                 value="<?php echo $_GET['package'] ?? ''; ?>" readonly>
        </div>

        <div>
          <label for="tempat">Tempat / Lokasi Keberangkatan</label>
          <input type="text" id="tempat" name="tempat" required>
        </div>

        <div>
          <label for="tanggal">Tanggal Keberangkatan</label>
          <input type="date" id="tanggal" name="tanggal" required>
        </div>

        <button type="submit" class="btn">Kirim Booking</button>
      </form>
    </div>

    <?php if ($bookingData): ?>
      <div class="preview-container">
        <h3>✅ Booking Berhasil!</h3>
        <div class="preview-box">
          <div class="preview-item"><strong>Nama:</strong> <?php echo htmlspecialchars($bookingData['nama']); ?></div>
          <div class="preview-item"><strong>Email:</strong> <?php echo htmlspecialchars($bookingData['email']); ?></div>
          <div class="preview-item"><strong>Telepon:</strong> <?php echo htmlspecialchars($bookingData['telepon']); ?></div>
          <div class="preview-item"><strong>Paket:</strong> <?php echo htmlspecialchars($bookingData['paket']); ?></div>
          <div class="preview-item"><strong>Tempat Keberangkatan:</strong> <?php echo htmlspecialchars($bookingData['tempat']); ?></div>
          <div class="preview-item"><strong>Tanggal:</strong> <?php echo htmlspecialchars($bookingData['tanggal']); ?></div>
        </div>

        <a href="history.php" class="btn-history">📜 Lihat Riwayat Booking</a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
