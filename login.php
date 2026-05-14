<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $username_esc = mysqli_real_escape_string($conn, $username);
    $result = mysqli_query($conn, "SELECT id, username, password FROM users WHERE username = '$username_esc'");

    if (mysqli_num_rows($result) == 0) {
        $error = "Username tidak ditemukan.";
    } else {
        $user = mysqli_fetch_assoc($result);

        if ($password != $user['password']) {
            $error = "Password tidak valid.";
        } else {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Booking Lab</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <div class="auth-card">
        <div class="auth-form-area">
            <h1 class="auth-title">LOGIN</h1>
            <p class="auth-subtitle">Selamat Datang Kembali</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <input
                    type="text"
                    name="username"
                    class="form-control mb-2"
                    placeholder="Username"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">

                <input
                    type="password"
                    name="password"
                    class="form-control mb-3"
                    placeholder="Password">

                <button type="submit" class="btn btn-ungu w-100 mb-2">Masuk</button>
            </form>

            <p class="auth-link-text">
                Belum punya akun? <a href="register.php">Register</a>
            </p>
        </div>

        <div class="auth-illustration">
            <span class="illus-icon">💻</span>
        </div>
    </div>

</body>

</html>