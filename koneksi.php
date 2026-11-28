<?php
// Informasi koneksi database
$servername = "localhost";
$username = "root";                       // Ganti dengan username database Anda
$password = "";                           // Ganti dengan password database Anda
$database = "perpustakaan";               // Ganti dengan nama database Anda

// Supaya error ditandai lewat return value (bukan exception),
// sehingga penanganan if/else di setiap file tetap berjalan konsisten.
mysqli_report(MYSQLI_REPORT_OFF);

// Membuat koneksi ke database
$conn = mysqli_connect($servername, $username, $password, $database);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error() .
        "<br>Pastikan MySQL berjalan (XAMPP) dan database <b>perpustakaan</b> sudah diimpor.");
}

mysqli_set_charset($conn, "utf8mb4");
?>
