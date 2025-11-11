# HENGKERTZY SERAM SEKALI 

Selamat datang di "Hengkertzy Seram Sekali", sebuah aplikasi web yang sengaja dibuat tidak aman (vulnerable-by-design) untuk tujuan edukasi.

Proyek ini mendemonstrasikan 4 kerentanan web paling umum dengan menunjukkan perbandingan langsung antara kode yang **jebol (vulnerable)** dan kode yang **aman (fixed)**.

## PERINGATAN KEAMANAN

**JANGAN PERNAH MENG-UPLOAD KODE INI KE SERVER HOSTING PUBLIK.**
Aplikasi ini sengaja dibuat tidak aman dan akan 100% diretas. Gunakan **HANYA** di `localhost` (XAMPP/Laragon) Anda.

---

##  Analisis Perbandingan: Vulnerable vs. Aman

Inilah inti dari proyek ini. Tabel berikut membedah perbedaan utama antara kode yang tidak aman dan perbaikannya.

| Kerentanan | Versi Vulnerable (Jebol) | Versi Aman (Fixed) |
| :--- | :--- | :--- |
| **SQL Injection (SQLi)** | **Masalah:** Menggabungkan input user (`$username`) langsung ke dalam string kueri SQL. | **Solusi:** Menggunakan **Prepared Statements** (`prepare` dan `bind_param`). |
| | **Kode:** `$sql = "SELECT * FROM users WHERE username = '$username'";` | **Kode:** `$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");` |
| | **Hasil:** Penyerang bisa "merusak" logika kueri. Payload `' OR '1'='1` dianggap sebagai **PERINTAH** SQL. | **Hasil:** Input user **selalu** diperlakukan sebagai **TEKS BIASA**. Payload `' OR '1'='1` akan dicari sebagai nama user. |
| | | |
| **Cross-Site Scripting (XSS)** | **Masalah:** Langsung `echo` data dari database (yang diisi user) ke halaman HTML. | **Solusi:** Membersihkan (Sanitize) semua output sebelum ditampilkan. |
| | **Kode:** `echo "<p>" . $row['comment'] . "</p>";` | **Kode:** `echo "<p>" . htmlspecialchars($row['comment']) . "</p>";` |
| | **Hasil:** Jika user memasukkan `<script>alert(1)</script>`, browser akan **menjalankannya**. | **Hasil:** `htmlspecialchars()` mengubah `<script>` menjadi `&lt;script&gt;` (teks biasa). Script **tidak akan berjalan**. |
| | | |
| **Kerentanan Upload File** | **Masalah:** Tidak ada pengecekan ekstensi file. Hanya memindahkan file apa adanya. | **Solusi:** Menerapkan **Whitelist** ekstensi file di sisi server. |
| | **Kode:** `move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);` | **Kode:** `if (in_array($fileType, $allowed_extensions)) { ... }` |
| | **Hasil:** Penyerang bisa meng-upload `shell.php` dan mengambil alih server. | **Hasil:** Hanya file `.jpg`, `.png`, dll. yang diizinkan. File `.php` akan **ditolak**. |
| | | |
| **Broken Access Control (IDOR)** | **Masalah:** Halaman (`bac_profile.php`) hanya mengecek `id` dari URL (`$_GET['id']`). | **Solusi:** Memvalidasi `id` dari URL **DAN** `id` dari Sesi (Session). |
| | **Kode:** `SELECT * FROM users WHERE id = ?` (menggunakan `$_GET['id']`) | **Kode:** `if ($_GET['id'] == $_SESSION['user_id'] || $_SESSION['role'] == 'admin') { ... }` |
| | **Hasil:** User `user` (ID 2) bisa melihat profil `admin` (ID 1) hanya dengan mengubah URL menjadi `?id=1`. | **Hasil:** User (ID 2) akan **DITOLAK** saat mencoba melihat `?id=1` karena ID Sesi-nya tidak cocok. |

---

##  Instalasi Lokal

1.  **Prasyarat:** Butuh server lokal (XAMPP atau Laragon).
2.  **Database:**
    * Buka `phpMyAdmin`.
    * Buat database baru bernama `db_vulnerable`.
    * Pilih database `db_vulnerable` > klik tab **Import**.
    * Import file `db_vulnerable.sql` yang ada di repositori ini.
3.  **Jalankan:**
    * Letakkan folder `hengkertzy/` di dalam `htdocs/` (XAMPP) atau `www/` (Laragon).
    * Buka browser dan kunjungi `http://localhost/hengkertzy/`.