<?php
include 'config.php';

// Proses verifikasi (ubah status)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi === 'terima') {
        $conn->query("UPDATE payments SET status = 'Diterima' WHERE id = $id");
    } elseif ($aksi === 'tolak') {
        $conn->query("UPDATE payments SET status = 'Ditolak' WHERE id = $id");
    }

    header("Location: admin_payments.php");
    exit;
}

// Ambil data pembayaran
$result = $conn->query("
    SELECT p.*, b.nama AS nama_pemesan, b.tempat, b.tanggal
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    ORDER BY p.tanggal_bayar DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Pembayaran</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #03045e, #0077b6);
        color: #fff;
        padding: 30px;
    }

    h1 {
        text-align: center;
        color: #fff;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        color: #000;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px 15px;
        text-align: center;
    }

    th {
        background: #0077b6;
        color: white;
    }

    tr:nth-child(even) {
        background: #f5f5f5;
    }

    img {
        width: 80px;
        height: auto;
        border-radius: 5px;
    }

    .status {
        font-weight: bold;
        border-radius: 8px;
        padding: 5px 10px;
        display: inline-block;
    }

    .Menunggu { background: #ffcc00; color: #333; }
    .Diterima { background: #4CAF50; color: white; }
    .Ditolak { background: #e63946; color: white; }

    .aksi-btn {
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 6px;
        color: white;
        font-weight: bold;
    }

    .terima { background: #4CAF50; }
    .tolak { background: #e63946; }
    .terima:hover { background: #2e8b57; }
    .tolak:hover { background: #b91c1c; }

    .bukti-link {
        color: #0077b6;
        text-decoration: none;
        font-weight: 600;
    }
    .bukti-link:hover { text-decoration: underline; }

    .logout {
        display: inline-block;
        background: #ff006e;
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .logout:hover { background: #d90429; }
</style>
</head>
<body>

<h1>📋 Daftar Pembayaran Masuk</h1>

<a href="index.php" class="logout">⬅ Kembali ke Dashboard</a>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pemesan</th>
            <th>Tempat</th>
            <th>Tanggal Berangkat</th>
            <th>Nama Rekening</th>
            <th>Metode</th>
            <th>Jumlah</th>
            <th>Bukti</th>
            <th>Tanggal Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['nama_pemesan']); ?></td>
                    <td><?= htmlspecialchars($row['tempat']); ?></td>
                    <td><?= htmlspecialchars($row['tanggal']); ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['metode']); ?></td>
                    <td>Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                    <td>
                        <a class="bukti-link" href="<?= $row['bukti']; ?>" target="_blank">Lihat Bukti</a>
                    </td>
                    <td><?= $row['tanggal_bayar']; ?></td>
                    <td><span class="status <?= $row['status']; ?>"><?= $row['status']; ?></span></td>
                    <td>
                        <?php if ($row['status'] === 'Menunggu'): ?>
                            <a href="?aksi=terima&id=<?= $row['id']; ?>" class="aksi-btn terima">Terima</a>
                            <a href="?aksi=tolak&id=<?= $row['id']; ?>" class="aksi-btn tolak">Tolak</a>
                        <?php else: ?>
                            <em>Terverifikasi</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="11">Belum ada pembayaran masuk.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
