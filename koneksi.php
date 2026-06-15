<?php
$host     = "localhost";
$username = "root";     // Sesuaikan dengan User DB Hosting
$password = "";     // Sesuaikan dengan Password DB Hosting
$database = "database_webgis";   // Sesuaikan dengan Nama DB Hosting

$koneksi = mysqli_connect($host, $username, $password, $database);
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
} else {
    mysqli_set_charset($koneksi, "utf8mb4");
}

// Alias $conn untuk kompatibilitas file-file yang menggunakan $conn
$conn = $koneksi;
?>
