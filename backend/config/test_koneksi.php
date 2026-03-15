<?php
// Load file .env
require_once __DIR__ . '/.env';

// Buat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("❌ Koneksi Gagal: " . mysqli_connect_error());
} else {
    echo "✅ Koneksi Berhasil!";
    echo "<br>";
    echo "Server: " . mysqli_get_server_info($conn);
    echo "<br>";
    echo "Database: " . mysqli_select_db($conn, DB_NAME) ? "Terkoneksi" : "Gagal";
}
?>