<?php
include 'db_connect.php'; // Untuk mengambil data session
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Broken Access Control (IDOR)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>Broken Access Control (IDOR)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Tes Halaman Profil (IDOR)</h2>
            <p>Ini adalah tes untuk 'Insecure Direct Object Reference' (IDOR). Tujuannya adalah mengakses data orang lain dengan memanipulasi ID di URL.</p>
            <br>

            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
                <p>ID Anda adalah: <strong><?php echo htmlspecialchars($_SESSION['user_id']); ?></strong></p>
                
                <h3>1. Skenario Vulnerable</h3>
                <p>Klik link di bawah untuk melihat profil Anda. Setelah halaman terbuka, coba ganti angka ID di URL bar browser Anda.</p>
                <p>Coba ganti ke <strong>id=1</strong> (Admin) atau <strong>id=2</strong> (User). Bisakah Anda melihat data sensitif mereka?</p>
                <a href="bac_profile.php?id=<?php echo $_SESSION['user_id']; ?>" class="btn">Lihat Profil Vulnerable</a>
                
                <hr style="margin: 20px 0;">

                <h3>2. Skenario Aman</h3>
                <p>Sekarang coba hal yang sama di halaman yang aman. Server akan mengecek apakah ID Anda cocok.</p>
                <a href="bac_profile_fixed.php?id=<?php echo $_SESSION['user_id']; ?>" class="btn">Lihat Profil Aman</a>

            <?php else: ?>
                <p class="message error">Anda harus login dulu untuk melakukan tes ini.</p>
                <a href="sqli.php" class="btn">Login Sekarang</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>