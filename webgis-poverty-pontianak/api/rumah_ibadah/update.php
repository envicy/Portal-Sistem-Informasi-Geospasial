<?php
header("Content-Type: application/json; charset=UTF-8");
require_once '../auth_helper.php';
requireAdmin();
include_once '../db_connect.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $id     = (int)$data->id;
    $nama   = $conn->real_escape_string($data->nama   ?? '');
    $jenis  = $conn->real_escape_string($data->jenis  ?? 'Masjid');
    $alamat = $conn->real_escape_string($data->alamat ?? '');
    $radius = (float)($data->radius ?? 500);
    $lat    = (float)$data->lat;
    $lng    = (float)$data->lng;

    $query = "UPDATE rumah_ibadah
              SET nama='$nama', jenis='$jenis', alamat='$alamat', radius=$radius, lat=$lat, lng=$lng
              WHERE id=$id";

    if ($conn->query($query)) {
        echo json_encode(["status" => "success", "message" => "Update berhasil."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal update: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID tidak diberikan."]);
}
?>
