<?php
$servername = "localhost";
$username_db = "root"; 
$password_db = "";
$dbname = "db_vulnerable";

// Buat koneksi
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Mulai session untuk (nanti) dipakai di Broken Access Control
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>