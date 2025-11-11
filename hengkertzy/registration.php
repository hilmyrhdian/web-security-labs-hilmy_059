<?php
include 'db_connect.php';
$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email']; // <-- BARU
    $no_telepon = $_POST['no_telepon']; // <-- BARU
    $role = 'user'; 

    // KODE AMAN: Menggunakan Prepared Statements
    // 1. Siapkan template kueri (dengan kolom baru)
    $stmt = $conn->prepare("INSERT INTO users (username, password, role, email, no_telepon) VALUES (?, ?, ?, ?, ?)");
    
    // 2. "Bind" (ikat) variabel. "sssss" = 5x string
    $stmt->bind_param("sssss", $username, $password, $role, $email, $no_telepon); 

    // 3. Eksekusi
    if ($stmt->execute()) {
        $message = "Akun '$username' berhasil dibuat!";
        $message_type = "success";
    } else {
        if ($conn->errno == 1062) {
            $message = "Error: Username '$username' sudah dipakai. Coba yang lain.";
            $message_type = "error";
        } else {
            $message = "Error: Registrasi gagal. " . $stmt->error;
            $message_type = "error";
        }
    }
    // 4. Tutup statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="registration.php" class="btn-register-top-right">Register</a>

    <div class="container">
        <header><h1>Registrasi Akun Baru</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Buat Akun</h2>
            <p>Silakan daftar akun baru. Role Anda akan otomatis menjadi 'user'.</p>
            
            <form method="POST" action="registration.php">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="no_telepon">Nomor Telepon:</label>
                    <input type="text" id="no_telepon" name="no_telepon" required>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>

            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>