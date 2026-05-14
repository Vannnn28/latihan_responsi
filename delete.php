<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($booking_id > 0) {
        mysqli_query($conn, "DELETE FROM bookings WHERE id = $booking_id AND user_id = $user_id");
    }
}

header("Location: index.php");
exit;
?>