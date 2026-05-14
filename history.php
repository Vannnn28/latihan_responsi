<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT b.id, l.nama_lab, b.tanggal, b.jam_peminjaman
     FROM bookings b
     JOIN laboratories l ON l.id = b.laboratory_id
     WHERE b.user_id = $user_id
     ORDER BY b.created_at DESC"
);

$bookings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - Booking Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar bg-white border-bottom shadow-sm px-4">
        <a class="navbar-brand" href="#">
            <span class="logo-box">C</span>
        </a>
        <ul class="navbar-nav d-flex flex-row gap-3">
            <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="history.php" class="nav-link active-nav">Riwayat</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Logout</a></li>
        </ul>
    </nav>

    <div class="container py-4">
        <h2 class="history-title">Cek riwayat peminjamanmu disini</h2>

        <div class="table-card">
            <?php if (empty($bookings)): ?>
                <p class="table-empty">Belum ada riwayat peminjaman.</p>
            <?php else: ?>
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Laboratorium</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $index => $b): ?>
                            <tr>
                                <td><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></td>
                                <td><?= htmlspecialchars($b['nama_lab']) ?></td>
                                <td><?= date('d/m/Y', strtotime($b['tanggal'])) ?> <?= $b['jam_peminjaman'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>