<?php
header("Content-Type: application/json; charset=UTF-8");
require_once '../auth_helper.php';
requireAdmin();
include_once '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->lat) && !empty($data->lng)) {
    $nama   = $conn->real_escape_string($data->nama   ?? '');
    $jenis  = $conn->real_escape_string($data->jenis  ?? 'Masjid');
    $alamat = $conn->real_escape_string($data->alamat ?? '');
    $radius = (float)($data->radius ?? 500);
    $lat    = (float)$data->lat;
    $lng    = (float)$data->lng;

    $query = "INSERT INTO rumah_ibadah (nama, jenis, alamat, radius, lat, lng)
              VALUES ('$nama', '$jenis', '$alamat', $radius, $lat, $lng)";

    if ($conn->query($query)) {
        echo json_encode(["status" => "success", "id" => $conn->insert_id, "message" => "Rumah Ibadah berhasil ditambahkan."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menambahkan: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
}
?>
