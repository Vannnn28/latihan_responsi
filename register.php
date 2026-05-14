<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($email) || empty($username) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($username) > 20) {
        $error = "Username tidak boleh lebih dari 20 karakter.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal terdiri dari 6 karakter.";
    } else {
        $username_esc = mysqli_real_escape_string($conn, $username);
        $email_esc    = mysqli_real_escape_string($conn, $email);
        $password_esc = mysqli_real_escape_string($conn, $password);

        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username_esc' OR email = '$email_esc'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username atau email sudah digunakan.";
        } else {
            $result = mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$username_esc', '$email_esc', '$password_esc')");

            if ($result) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan, coba lagi.";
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
    <title>Register - Booking Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <div class="auth-card">
        <div class="auth-illustration">
            <span class="illus-icon">🖥️</span>
        </div>

        <div class="auth-form-area">
            <h1 class="auth-title">REGISTER</h1>
            <p class="auth-subtitle">Mulai ajukan peminjaman lab</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <input
                    type="email"
                    name="email"
                    class="form-control mb-2"
                    placeholder="Email"
                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

                <input
                    type="text"
                    name="username"
                    class="form-control mb-2"
                    placeholder="Username"
                    maxlength="20"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">

                <input
                    type="password"
                    name="password"
                    class="form-control mb-3"
                    placeholder="Password">

                <button type="submit" class="btn btn-ungu w-100 mb-2">Buat Akun</button>
            </form>

            <p class="auth-link-text">
                Sudah punya akun? <a href="login.php">Login</a>
            </p>
        </div>
    </div>

</body>

</html>