<?php
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["fileToUpload"])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    
    // VULNERABLE CODE: Tidak ada pengecekan tipe file, ekstensi, atau ukuran.
    // Langsung pindahkan file yang di-upload.
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $message = "File ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " berhasil di-upload.";
        $message_type = "success";
        $file_link = $target_file;
    } else {
        $message = "Maaf, terjadi error saat meng-upload file.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>File Upload Test</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>File Upload (Vulnerable)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Upload Gambar Profil (Vulnerable)</h2>
            <p>Fitur ini seharusnya hanya untuk gambar. Coba upload file selain gambar (misal: .php, .html).</p>
            <form action="upload.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="fileToUpload">Pilih file:</label>
                    <input type="file" name="fileToUpload" id="fileToUpload">
                </div>
                <button type="submit" class="btn" name="submit">Upload File</button>
            </form>

            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                    <?php if (isset($file_link)): ?>
                        <br>Anda bisa mengaksesnya di: <a href="<?php echo $file_link; ?>" target="_blank"><?php echo $file_link; ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <br>
            <a href="upload_fixed.php" class="btn">Lihat Versi Aman (Fixed)</a>
        </div>
    </div>
</body>
</html>