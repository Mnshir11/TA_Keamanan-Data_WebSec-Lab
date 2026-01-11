<?php
// detail.php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? '';

// VULN: tidak ada validasi kepemilikan, hanya cek berdasarkan id di URL
$sql = "SELECT id, username, role FROM users WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail User - WebSec Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div>
            <div class="app-title">Detail User</div>
            <div class="app-subtitle">Halaman untuk demonstrasi Broken Access Control</div>
        </div>
        <div class="app-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Informasi User</div>
            <p class="card-desc">
                Perhatikan bahwa sistem hanya bergantung pada parameter <code>id</code> di URL tanpa cek otorisasi.
            </p>
        </div>

        <?php if ($user): ?>
            <p style="font-size:14px; color:#e5e7eb; margin-bottom:6px;">ID: <?php echo $user['id']; ?></p>
            <p style="font-size:14px; color:#e5e7eb; margin-bottom:6px;">Username: <?php echo htmlspecialchars($user['username']); ?></p>
            <p style="font-size:14px; color:#e5e7eb;">Role: <?php echo htmlspecialchars($user['role']); ?></p>
        <?php else: ?>
            <div class="alert alert-error">User tidak ditemukan.</div>
        <?php endif; ?>

        <p class="helper-text">
            Coba ubah nilai <code>id</code> di URL, misalnya
            <code>?id=1</code>, <code>?id=2</code>, dan seterusnya, lalu amati perubahan data.
        </p>
    </div>
</div>
</body>
</html>

