<?php
// bac_fixed.php
include 'db_connect.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Broken Access Control (Fixed)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>Broken Access Control (Fixed)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Portal Pengguna (Aman)</h2>
            <p>Sekarang, panel admin (<strong>admin_panel_fixed.php</strong>) memiliki pengecekan di sisi server.</p>
            
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                <p>Anda login sebagai <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                <p>Role Anda: <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>
            <?php else: ?>
                <p>Anda belum login. Silakan login dulu di halaman <a href="sqli_fixed.php">SQL Injection (Fixed)</a> untuk mendapatkan session.</p>
            <?php endif; ?>

            <br>
            <p>Coba akses panel admin yang aman. Jika Anda bukan 'admin', Anda akan ditolak.</p>
            <br>
            <a href="admin_panel_fixed.php" target="_blank" class="btn">Coba Akses Panel Admin (Aman)</a>
            <br><br>
            <a href="bac.php" class="btn">Kembali ke Versi Vulnerable</a>
        </div>
    </div>
</body>
</html>