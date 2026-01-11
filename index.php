<?php
// index.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>WebSec Lab Sederhana</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div>
            <div class="app-title">Web Security Lab</div>
            <div class="app-subtitle">Mini lab PHP + MySQL untuk tugas keamanan aplikasi web</div>
        </div>
        <div class="app-nav">
            <a href="login.php">Login</a>
            <a href="xss_comment.php">XSS Lab</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Ringkasan Lab</div>
            <p class="card-desc">
                Aplikasi sederhana ini berisi modul login, detail user, dan komentar yang sengaja dibuat rentan
                untuk latihan analisis SQL Injection, Broken Access Control, dan XSS.
            </p>
        </div>
        <ul style="font-size:13px; color:#d1d5db; margin-left:18px; line-height:1.6;">
            <li>Gunakan hanya di localhost untuk keperluan praktikum.</li>
            <li>Uji request dengan Burp Suite menggunakan fitur Proxy dan Repeater.</li>
            <li>Dokumentasikan temuan kerentanan dan rekomendasi mitigasi di laporan.</li>
        </ul>
    </div>
</div>
</body>
</html>
