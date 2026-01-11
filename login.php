<?php
// login.php
session_start();
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ====== VERSI LAB: BYPASS LOGIN DENGAN POLA ' OR '1'='1 ======
    // Jika password mengandung pola klasik SQLi, langsung dianggap berhasil
    if (strpos($password, "' OR '1'='1") !== false) {
        // Paksa login sebagai admin tanpa cek password asli
        $sqlBypass = "SELECT * FROM users WHERE username = 'admin' LIMIT 1";
        $resultBypass = mysqli_query($conn, $sqlBypass);

        if ($resultBypass && mysqli_num_rows($resultBypass) === 1) {
            $user = mysqli_fetch_assoc($resultBypass);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        }
    }

    // ====== LOGIN NORMAL (tetap rentan SQLi karena concat string) ======
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $message = 'Login gagal.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - WebSec Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div>
            <div class="app-title">Login Panel</div>
            <div class="app-subtitle">Simulasi login rentan SQL Injection</div>
        </div>
        <div class="app-nav">
            <a href="index.php">Beranda</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Masuk ke dashboard</div>
            <p class="card-desc">
                Gunakan kredensial normal atau coba payload SQL Injection untuk kebutuhan analisis.
            </p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-error"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="mis. admin">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="mis. admin123">
            </div>
            <button type="submit" class="btn">Login</button>

            <p class="helper-text">
                Hint normal: <code>admin / admin123</code><br>
                Hint SQLi (password): <code>' OR '1'='1</code>
            </p>
        </form>
    </div>
</div>
</body>
</html>
