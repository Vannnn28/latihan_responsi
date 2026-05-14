<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$user_id   = $_SESSION['user_id'];
$today     = date('Y-m-d');
$all_slots = ['08:00', '10:30', '13:00', '15:30'];

$search     = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_jam = isset($_GET['jam']) ? $_GET['jam'] : '';
$search_param = '%' . mysqli_real_escape_string($conn, $search) . '%';
$today_esc    = mysqli_real_escape_string($conn, $today);

$result_labs = mysqli_query(
    $conn,
    "SELECT l.id, l.nama_lab,
         GROUP_CONCAT(b.jam_peminjaman) AS booked_slots
     FROM laboratories l
     LEFT JOIN bookings b ON b.laboratory_id = l.id AND b.tanggal = '$today_esc'
     WHERE l.nama_lab LIKE '$search_param'
     GROUP BY l.id, l.nama_lab"
);

$available_labs = [];
while ($lab = mysqli_fetch_assoc($result_labs)) {
    $booked = $lab['booked_slots'] ? explode(',', $lab['booked_slots']) : [];

    $free_slots = [];
    foreach ($all_slots as $slot) {
        if (!in_array($slot, $booked)) {
            if ($filter_jam === '' || $slot === $filter_jam) {
                $free_slots[] = $slot;
            }
        }
    }

    if (!empty($free_slots)) {
        $available_labs[] = [
            'id'         => $lab['id'],
            'nama_lab'   => $lab['nama_lab'],
            'free_slots' => $free_slots,
        ];
    }
}

$result_bookings = mysqli_query(
    $conn,
    "SELECT b.id, l.nama_lab, b.tanggal, b.jam_peminjaman, b.created_at
     FROM bookings b
     JOIN laboratories l ON l.id = b.laboratory_id
     WHERE b.user_id = $user_id
     ORDER BY b.created_at DESC
     LIMIT 5"
);

$bookings = [];
while ($row = mysqli_fetch_assoc($result_bookings)) {
    $bookings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Booking Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar bg-white border-bottom shadow-sm px-4">
        <a class="navbar-brand" href="#">
            <span class="logo-box">C</span>
        </a>
        <ul class="navbar-nav d-flex flex-row gap-3">
            <li class="nav-item"><a href="index.php" class="nav-link active-nav">Home</a></li>
            <li class="nav-item"><a href="history.php" class="nav-link">Riwayat</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Logout</a></li>
        </ul>
    </nav>

    <div class="container py-4 pb-5">
        <form method="GET" action="index.php" class="d-flex gap-2 mb-3">
            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Cari laboratorium"
                value="<?= htmlspecialchars($search) ?>">
            <input type="checkbox" id="toggleFilter" class="filter-toggle"
                <?= $filter_jam ? 'checked' : '' ?>>
            <label for="toggleFilter" class="btn-filter">&#9651; filter</label>
        </form>

        <form method="GET" action="index.php">
            <?php if ($search): ?>
                <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <?php endif; ?>
            <div class="filter-panel" style="<?= $filter_jam ? 'display:block;' : '' ?>">
                <p class="filter-panel-title">Filter Jam Peminjaman</p>
                <div class="filter-radios">
                    <label>
                        <input type="radio" name="jam" value="" <?= $filter_jam === '' ? 'checked' : '' ?>>
                        Semua
                    </label>
                    <?php foreach ($all_slots as $slot): ?>
                        <label>
                            <input type="radio" name="jam" value="<?= $slot ?>" <?= $filter_jam === $slot ? 'checked' : '' ?>>
                            <?= $slot ?>
                        </label>
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-ungu btn-sm ms-auto">Terapkan</button>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>

        <h2 class="section-title-center">Laboratorium yang tersedia hari ini</h2>

        <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
            <?php if (empty($available_labs)): ?>
                <div class="col-12">
                    <p class="empty-state">Tidak ada laboratorium yang tersedia.</p>
                </div>
            <?php else: ?>
                <?php foreach ($available_labs as $lab): ?>
                    <div class="col">
                        <div class="lab-card">
                            <div class="lab-card-name"><?= htmlspecialchars($lab['nama_lab']) ?></div>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($lab['free_slots'] as $slot): ?>
                                    <span class="badge-jam"><?= $slot ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <h2 class="section-title-left">Ajuan pinjaman saat ini</h2>

        <div class="row row-cols-1 row-cols-md-2 g-3">
            <?php if (empty($bookings)): ?>
                <div class="col-12">
                    <p class="empty-state">Belum ada peminjaman.</p>
                </div>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                    <div class="col">
                        <div class="booking-card">
                            <div class="booking-card-name"><?= htmlspecialchars($b['nama_lab']) ?></div>
                            <div class="booking-card-date">
                                <?= date('d/m/Y', strtotime($b['tanggal'])) ?>
                                <?= date('H:i', strtotime($b['created_at'])) ?>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge-jam"><?= $b['jam_peminjaman'] ?></span>
                            </div>
                            <div class="d-flex gap-2">
                                <form method="POST" action="delete.php">
                                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                    <button type="submit" class="btn-hapus"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        HAPUS
                                    </button>
                                </form>
                                <a href="edit.php?id=<?= $b['id'] ?>" class="btn-edit">EDIT</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

    <a href="add.php" class="fab">+</a>

</body>

</html>