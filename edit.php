<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$user_id   = $_SESSION['user_id'];
$error     = '';
$all_slots = ['08:00', '10:30', '13:00', '15:30'];

$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result  = mysqli_query(
    $conn,
    "SELECT b.*, l.nama_lab FROM bookings b
     JOIN laboratories l ON l.id = b.laboratory_id
     WHERE b.id = $booking_id AND b.user_id = $user_id"
);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ubah'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jam     = mysqli_real_escape_string($conn, $_POST['jam_peminjaman']);

    if (empty($tanggal) || empty($jam)) {
        $error = "Semua field wajib diisi.";
    } elseif (!in_array($jam, $all_slots)) {
        $error = "Jam peminjaman tidak valid.";
    } else {
        $lab_id = $booking['laboratory_id'];

        $cek = mysqli_query(
            $conn,
            "SELECT id FROM bookings
             WHERE laboratory_id = $lab_id AND tanggal = '$tanggal' AND jam_peminjaman = '$jam' AND id != $booking_id"
        );

        if (mysqli_num_rows($cek) > 0) {
            $error = "Waktu yang dipilih sudah tidak tersedia.";
        } else {
            $update = mysqli_query(
                $conn,
                "UPDATE bookings SET tanggal = '$tanggal', jam_peminjaman = '$jam'
                 WHERE id = $booking_id AND user_id = $user_id"
            );

            if ($update) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal mengubah data. Coba lagi.";
            }
        }
    }
}

$current_tanggal = isset($_POST['tanggal'])         ? $_POST['tanggal']         : $booking['tanggal'];
$current_jam     = isset($_POST['jam_peminjaman'])  ? $_POST['jam_peminjaman']  : $booking['jam_peminjaman'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - Booking Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="page-header-bar">Silahkan Masukkan Data</div>

    <div class="container">

        <?php if ($error): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" action="edit.php?id=<?= $booking_id ?>">

                <!-- Nama Lab (tidak bisa diubah) -->
                <div class="mb-3">
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($booking['nama_lab']) ?>"
                        disabled>
                </div>

                <!-- Tanggal Peminjaman -->
                <div class="mb-3">
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= htmlspecialchars($current_tanggal) ?>">
                </div>

                <!-- Pilih Jam -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jam Mulai</label>
                    <div class="radio-group">
                        <?php foreach ($all_slots as $slot): ?>
                            <label>
                                <input type="radio" name="jam_peminjaman" value="<?= $slot ?>"
                                    <?= $current_jam === $slot ? 'checked' : '' ?>>
                                <?= $slot ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex gap-3 mt-4">
                    <button type="submit" name="ubah" class="btn btn-ungu flex-fill">UBAH PINJAMAN</button>
                    <a href="index.php" class="btn btn-outline-ungu flex-fill">BATALKAN</a>
                </div>

            </form>
        </div>

    </div>

</body>

</html>