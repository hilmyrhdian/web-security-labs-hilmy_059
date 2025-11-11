<?php
include 'db_connect.php';

if (!isset($_SESSION['loggedin'])) {
    die("Error: Anda harus login dulu! <a href='sqli.php'>Login di sini</a>");
}

$requested_id = $_GET['id'];
$logged_in_id = $_SESSION['user_id'];
$logged_in_role = $_SESSION['role'];

// --- FIXED CODE ---
// Kita cek: Apakah user yang diminta adalah user yang login?
// ATAU apakah yang login adalah admin? (Admin boleh lihat semua)
if ($requested_id != $logged_in_id && $logged_in_role != 'admin') {
    die("Error 403: Akses Ditolak! Anda tidak berhak melihat profil ini. <a href='bac.php'>Kembali</a>");
}

// Jika lolos pengecekan, baru ambil data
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
    <title>Profil (Aman)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>Profil Pengguna (Aman)</h1></header>
        <nav><a href="index.php">Home</a> | <a href="bac.php">Kembali ke Tes BAC</a></nav>

        <div class="card">
            <h2>Data Profil untuk ID: <?php echo htmlspecialchars($requested_id); ?></h2>
            <p>Anda melihat ini karena Anda adalah pemilik profil ATAU seorang admin.</p>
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