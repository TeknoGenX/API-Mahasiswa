<?php
header("Content-Type: application/json");
include 'db.php';
$sql = "SELECT * FROM mahasiswa";
$result = $conn->query($sql);
$mahasiswa = [];
while ($row = $result->fetch_assoc()) {
    $mahasiswa[] = $row;
}
echo json_encode([
    "message" => "Daftar semua mahasiswa",
    "data" => $mahasiswa
]);
?>
