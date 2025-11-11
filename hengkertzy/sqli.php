<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// BATAS PENAMBAHAN

include 'db_connect.php';
$message = '';
include 'db_connect.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // VULNERABLE CODE: Langsung menggabungkan input ke kueri SQL
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $message = "Login berhasil! Selamat datang, " . htmlspecialchars($user['username']) . ". Role Anda: " . htmlspecialchars($user['role']);
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];
    } else {
        $message = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Test</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>SQL Injection</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Halaman Login (Vulnerable)</h2>
            <p>Coba login sebagai 'admin' tanpa tahu password-nya.</p>
            <form method="POST" action="sqli.php">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username">
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                </div>
                <button type="submit" class="btn">Login</button>
            </form>

            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'berhasil') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <br>
            <a href="sqli_fixed.php" class="btn">Lihat Versi Aman (Fixed)</a>
        </div>
    </div>
</body>
</html>