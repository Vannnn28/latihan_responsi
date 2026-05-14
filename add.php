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

$result_labs = mysqli_query($conn, "SELECT id, nama_lab FROM laboratories ORDER BY nama_lab");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajukan'])) {
    $lab_id    = (int)$_POST['laboratory_id'];
    $tanggal   = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jam       = mysqli_real_escape_string($conn, $_POST['jam_peminjaman']);
    $keperluan = mysqli_real_escape_string($conn, trim($_POST['keperluan'] ?? 'Peminjaman laboratorium'));

    if (empty($lab_id) || empty($tanggal) || empty($jam)) {
        $error = "Semua field wajib diisi.";
    } elseif (!in_array($jam, $all_slots)) {
        $error = "Jam peminjaman tidak valid.";
    } else {
        $cek = mysqli_query(
            $conn,
            "SELECT id FROM bookings
             WHERE laboratory_id = $lab_id AND tanggal = '$tanggal' AND jam_peminjaman = '$jam'"
        );

        if (mysqli_num_rows($cek) > 0) {
            $error = "Waktu yang dipilih sudah tidak tersedia.";
        } else {
            $result = mysqli_query(
                $conn,
                "INSERT INTO bookings (user_id, laboratory_id, tanggal, jam_peminjaman, keperluan)
                 VALUES ($user_id, $lab_id, '$tanggal', '$jam', '$keperluan')"
            );

            if ($result) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal menyimpan peminjaman. Coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Booking - Booking Lab</title>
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
            <form method="POST" action="add.php">
                <div class="mb-3">
                    <select name="laboratory_id" class="form-select">
                        <option value="">Nama Laboratorium</option>
                        <?php while ($lab = mysqli_fetch_assoc($result_labs)): ?>
                            <option value="<?= $lab['id'] ?>"
                                <?= (isset($_POST['laboratory_id']) && $_POST['laboratory_id'] == $lab['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lab['nama_lab']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= isset($_POST['tanggal']) ? htmlspecialchars($_POST['tanggal']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jam Mulai</label>
                    <div class="radio-group">
                        <?php foreach ($all_slots as $slot): ?>
                            <label>
                                <input type="radio" name="jam_peminjaman" value="<?= $slot ?>"
                                    <?= (isset($_POST['jam_peminjaman']) && $_POST['jam_peminjaman'] === $slot) ? 'checked' : '' ?>>
                                <?= $slot ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <a href="index.php" class="btn btn-outline-ungu flex-fill">BATALKAN PINJAMAN</a>
                    <button type="submit" name="ajukan" class="btn btn-ungu flex-fill">AJUKAN PINJAMAN</button>
                </div>

            </form>
        </div>

    </div>

</body>

</html>