<?php
// xss_view.php
require_once 'db.php';

$sql = "SELECT id, name, message, created_at FROM comments ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lihat Komentar (XSS) - WebSec Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div>
            <div class="app-title">Komentar</div>
            <div class="app-subtitle">Halaman ini menampilkan payload XSS yang sudah tersimpan</div>
        </div>
        <div class="app-nav">
            <a href="xss_comment.php">Tambah komentar</a>
            <a href="index.php">Beranda</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Daftar komentar</div>
            <p class="card-desc">
                Perhatikan bahwa kolom komentar tidak disanitasi, sehingga script akan langsung dieksekusi.
            </p>
        </div>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Komentar</th>
                    <th>Waktu</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <!-- VULN: message ditampilkan langsung tanpa htmlspecialchars -->
                        <td><?php echo $row['message']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <p class="helper-text">
            Coba isi komentar dengan script, lalu reload halaman ini dan amati perilakunya.
        </p>
    </div>
</div>
</body>
</html>
