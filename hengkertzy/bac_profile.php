<?php
include 'db_connect.php';

// Cek login dulu
if (!isset($_SESSION['loggedin'])) {
    die("Error: Anda harus login dulu untuk melihat profil! <a href='sqli.php'>Login di sini</a>");
}

// Ambil ID dari URL (misal: bac_profile.php?id=1)
$requested_id = $_GET['id'];

// --- VULNERABLE CODE ---
// Tidak ada pengecekan apakah user yang login = user yang di-request.
// Langsung ambil data dari database.

$stmt = $conn->prepare("SELECT username, role, email, no_telepon FROM users WHERE id = ?");
$stmt->bind_param("i", $requested_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if (!$profile) {
    die("Error: Profil tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil (Vulnerable)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>Profil Pengguna (Vulnerable)</h1></header>
        <nav><a href="index.php">Home</a> | <a href="bac.php">Kembali ke Tes BAC</a></nav>

        <div class="card">
            <h2>Data Profil untuk ID: <?php echo htmlspecialchars($requested_id); ?></h2>
            <p>Jika Anda bisa melihat data orang lain, ini jebol!</p>
            <br>
            <div class="form-group">
                <label>Username:</label>
                <input type="text" value="<?php echo htmlspecialchars($profile['username']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Role:</label>
                <input type="text" value="<?php echo htmlspecialchars($profile['role']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Email (Data Sensitif):</label>
                <input type="text" value="<?php echo htmlspecialchars($profile['email']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>No. Telepon (Data Sensitif):</label>
                <input type="text" value="<?php echo htmlspecialchars($profile['no_telepon']); ?>" readonly>
            </div>
        </div>
    </div>
</body>
</html>