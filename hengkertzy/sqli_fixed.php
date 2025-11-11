<?php
include 'db_connect.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // FIXED CODE: Menggunakan Prepared Statements
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password); // "ss" = string, string
    
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $message = "Login berhasil! Selamat datang, " . htmlspecialchars($user['username']) . ". Role Anda: " . htmlspecialchars($user['role']);
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];
    } else {
        $message = "Username atau password salah! (SQL Injection Gagal)";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection (Fixed)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>SQL Injection (Fixed)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Halaman Login (Aman)</h2>
            <p>Coba gunakan payload SQL Injection di sini. Seharusnya tidak berhasil.</p>
            <form method="POST" action="sqli_fixed.php">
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
            <a href="sqli.php" class="btn">Kembali ke Versi Vulnerable</a>
        </div>
    </div>
</body>
</html>