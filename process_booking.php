<?php
include 'db.php'; // koneksi $conn (mysqli)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil & bersihkan input
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $package = trim($_POST['package'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $tempat  = trim($_POST['tempat'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? ''); // format YYYY-MM-DD atau ''

    // validasi sederhana tanggal (jika diisi)
    if ($tanggal !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!($d && $d->format('Y-m-d') === $tanggal)) {
            die('Format tanggal tidak valid.');
        }
    } else {
        $tanggal = null; // kosong -> NULL di DB
    }

    // Siapkan query berbeda jika tanggal = NULL
    if ($tanggal === null) {
        $sql = "INSERT INTO bookings (name, email, phone, package, message, tempat, tanggal)
                VALUES (?, ?, ?, ?, ?, ?, NULL)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $email, $phone, $package, $message, $tempat);
    } else {
        $sql = "INSERT INTO bookings (name, email, phone, package, message, tempat, tanggal)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $name, $email, $phone, $package, $message, $tempat, $tanggal);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Booking berhasil dikirim!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
