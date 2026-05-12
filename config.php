<?php
// Konfigurasi Database
$localhost = "localhost";
$username = "root";
$password = "";
$database = "web_sulsel";

// Buat koneksi
$conn = mysqli_connect($localhost, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");
?>
