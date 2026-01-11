<?php
// dashboard.php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT id, username, role FROM users";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - WebSec Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div>
            <div class="app-title">Dashboard</div>
            <div class="app-subtitle">Daftar user untuk latihan Broken Access Control</div>
        </div>
        <div class="app-nav">
            <a href="index.php">Beranda</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Daftar User</div>
            <p class="card-desc">
                Klik tombol detail, lalu manipulasi parameter <code>id</code> di URL untuk menguji Broken Access Control.
            </p>
        </div>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td>
                            <a href="detail.php?id=<?php echo $row['id']; ?>">Lihat detail</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <p class="helper-text">
            Contoh: setelah login sebagai user biasa, ubah URL
            <code>detail.php?id=2</code> menjadi <code>detail.php?id=1</code> dan amati perbedaannya.
        </p>
    </div>
</div>
</body>
</html>
