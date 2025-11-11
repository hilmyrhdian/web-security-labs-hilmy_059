<?php
// logout.php

// Selalu mulai sesi untuk bisa mengaksesnya
session_start();

// Hapus semua variabel di dalam sesi
session_unset();

// Hancurkan sesi itu sendiri
session_destroy();

// Arahkan pengguna kembali ke halaman utama
header("Location: index.php");
exit;
?>