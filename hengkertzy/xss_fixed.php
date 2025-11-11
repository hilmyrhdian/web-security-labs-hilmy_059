<?php
include 'db_connect.php';

// Logika submit form sama, XSS terjadi saat menampilkan, bukan saat menyimpan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment'])) {
    $name = $_POST['name'];
    $comment = $_POST['comment']; // Input masih boleh apa adanya

    $stmt = $conn->prepare("INSERT INTO guestbook (name, comment) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $comment);
    $stmt->execute();
    $stmt->close();
    
    header("Location: xss_fixed.php");
    exit();
}

$comments_result = $conn->query("SELECT * FROM guestbook ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>XSS (Fixed)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>Cross-Site Scripting (Fixed)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Buku Tamu (Aman)</h2>
            <p>Coba masukkan script. Seharusnya script akan tampil sebagai teks biasa.</p>
            <form method="POST" action="xss_fixed.php">
                <div class="form-group">
                    <label for="name">Nama:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="comment">Komentar:</label>
                    <textarea id="comment" name="comment" required></textarea>
                </div>
                <button type="submit" class="btn">Kirim</button>
            </form>
        </div>

        <div class="card">
            <h2>Komentar yang Ada</h2>
            <?php
            if ($comments_result->num_rows > 0) {
                while($row = $comments_result->fetch_assoc()) {
                    // FIXED CODE: Sanitasi output menggunakan htmlspecialchars()
                    $safe_name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                    $safe_comment = htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8');
                    $safe_time = htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8');

                    echo "<div class='comment-box'>";
                    echo "<strong>" . $safe_name . "</strong> (" . $safe_time . ")<br>";
                    echo "<p>" . $safe_comment . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>Belum ada komentar.</p>";
            }
            ?>
        </div>
        <a href="xss.php" class="btn">Kembali ke Versi Vulnerable</a>
    </div>
</body>
</html>