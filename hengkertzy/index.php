<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hengkertzy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <body>
    <?php 
        // Cek apakah user sudah login
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): 
        ?>
            <a href="logout.php" class="nav-logout">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
        <?php else: ?>
            <a href="registration.php" class="nav-register">Register User</a>
        <?php endif; ?>

    <div class="container">
        <header>
            <h1>HENGKERTZY SERAM SEKALI</h1>
            <p>Sebuah platform asik untuk belajar keamanan web.</p>
        </header>

    <nav>
            <a href="index.php">Home</a>
            <a href="sqli.php">SQL Injection</a>
            <a href="xss.php">Cross-Site Scripting</a>
            <a href="upload.php">File Upload Vuln</a>
            <a href="bac.php">Broken Access Control</a>
            
        </nav>

        <div class="card">
            <h2>Selamat Datang!</h2>
            <p>Ini adalah aplikasi web yang sengaja dibuat ga aman tapi keren untuk tujuan knowledge kece.</p>
            <p>Dipilih be mau nyoba eksekusi yang mana kaka ganteng / cantik.</p>
            <br>
            <p><strong>Penting:</strong> Jangan pernah mencoba serangan ini pada website yang bukan milik Anda. Gunakan aplikasi ini hanya di lingkungan lokal Anda.</p>
        </div>
    </div>
</body>
</html>