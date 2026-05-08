<?php
// koneksi.php - File untuk menghubungkan aplikasi dengan database MySQL
$host       = "localhost";
$user       = "root"; // Username default XAMPP
$password   = "";     // Password default XAMPP (kosong)
$database   = "db_perpustakaan";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>