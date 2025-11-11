<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment'])) {
    $name = $_POST['name'];
    $comment = $_POST['comment']; // VULNERABLE: Input tidak disanitasi

    $stmt = $conn->prepare("INSERT INTO guestbook (name, comment) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $comment);
    $stmt->execute();
    $stmt->close();
    
    // Redirect untuk mencegah re-submit form
    header("Location: xss.php");
    exit();
}

// Ambil semua komentar
$comments_result = $conn->query("SELECT * FROM guestbook ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>XSS Test</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>Cross-Site Scripting (XSS)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Buku Tamu (Vulnerable)</h2>
            <p>Tinggalkan komentar. Coba masukkan tag HTML atau script.</p>
            <form method="POST" action="xss.php">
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
                    echo "<div class='comment-box'>";
                    echo "<strong>" . $row['name'] . "</strong> (" . $row['created_at'] . ")<br>";
                    // VULNERABLE: Output langsung di-echo ke HTML
                    echo "<p>" . $row['comment'] . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>Belum ada komentar.</p>";
            }
            ?>
        </div>
        <a href="xss_fixed.php" class="btn">Lihat Versi Aman (Fixed)</a>
    </div>
</body>
</html>