<?php
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["fileToUpload"])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // FIXED CODE: Pengecekan ekstensi file (Whitelist)
    $allowed_extensions = array("jpg", "jpeg", "png", "gif");

    if (in_array($imageFileType, $allowed_extensions)) {
        // Cek juga ukuran file (contoh: max 1MB)
        if ($_FILES["fileToUpload"]["size"] > 1000000) {
            $message = "Maaf, file Anda terlalu besar (Max 1MB).";
            $message_type = "error";
        } else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $message = "File gambar ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " berhasil di-upload.";
                $message_type = "success";
                $file_link = $target_file;
            } else {
                $message = "Maaf, terjadi error saat meng-upload file.";
                $message_type = "error";
            }
        }
    } else {
        $message = "Maaf, hanya file JPG, JPEG, PNG, & GIF yang diperbolehkan.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>File Upload (Fixed)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>File Upload (Fixed)</h1></header>
        <nav><a href="index.php">Home</a></nav>

        <div class="card">
            <h2>Upload Gambar Profil (Aman)</h2>
            <p>Coba upload file .php. Seharusnya ditolak.</p>
            <form action="upload_fixed.php" method="post" enctype="multipart/form-data">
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
            <a href="upload.php" class="btn">Kembali ke Versi Vulnerable</a>
        </div>
    </div>
</body>
</html>