<?php
header("Content-Type: application/json; charset=UTF-8");
include_once '../db_connect.php';

$query = "SELECT * FROM rumah_ibadah";
$result = $conn->query($query);

$arr = array();

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $item = array(
            "id" => $row['id'],
            "nama" => $row['nama'],
            "jenis" => $row['jenis'],
            "alamat" => $row['alamat'],
            "radius" => (float)$row['radius'],
            "lat" => (float)$row['lat'],
            "lng" => (float)$row['lng']
        );
        array_push($arr, $item);
    }
    echo json_encode(["status" => "success", "data" => $arr]);
} else {
    echo json_encode(["status" => "success", "data" => []]);
}
?>
