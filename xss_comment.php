<?php
// xss_comment.php
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name']    ?? '';
    $comment = $_POST['comment'] ?? '';

    // Hanya di-escape supaya tidak error SQL (bukan untuk mencegah XSS)
    $name_esc    = mysqli_real_escape_string($conn, $name);
    $comment_esc = mysqli_real_escape_string($conn, $comment);

    // Tetap rentan XSS karena nanti ditampilkan tanpa htmlspecialchars di xss_view.php
    $sql = "INSERT INTO comments (name, message) VALUES ('$name_esc', '$comment_esc')";
    if (mysqli_query($conn, $sql)) {
        $message = 'Komentar tersimpan.';
    } else {
        $message = 'Gagal menyimpan komentar: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Komentar (XSS) - WebSec Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div>
            <div class="app-title">XSS Comment</div>
            <div class="app-subtitle">Form komentar rentan terhadap Stored XSS</div>
        </div>
        <div class="app-nav">
            <a href="xss_view.php">Lihat komentar</a>
            <a href="index.php">Beranda</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Tambah komentar baru</div>
            <p class="card-desc">
                Input disimpan apa adanya di database, sehingga script akan dieksekusi saat ditampilkan kembali.
            </p>
        </div>

        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'tersimpan') !== false ? 'alert-success' : 'alert-error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" placeholder="Nama Anda">
            </div>
            <div class="form-group">
                <label>Komentar</label>
                <textarea name="comment" placeholder="Tulis komentar atau payload XSS di sini"></textarea>
            </div>
            <button type="submit" class="btn">Kirim</button>

            <p class="helper-text">
                Contoh payload XSS: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
            </p>
        </form>
    </div>
</div>
</body>
</html>
