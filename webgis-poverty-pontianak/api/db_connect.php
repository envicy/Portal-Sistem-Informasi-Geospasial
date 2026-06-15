<?php
require_once __DIR__ . '/../../koneksi.php';
// $conn dan $koneksi sudah tersedia dari koneksi.php
// Set charset (sudah dihandle di koneksi.php, tapi aman untuk dipastikan)
if ($conn && !$conn->connect_error) {
    $conn->set_charset("utf8mb4");
}
?>
