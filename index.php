<?php
header("Content-Type: application/json");
echo json_encode([
    "message" => "API Mahasiswa dengan PHP + MySQL 🚀",
    "routes" => [
        "GET" => "/api_mahasiswa/read.php",
        "POST" => "/api_mahasiswa/create.php",
        "PUT" => "/api_mahasiswa/update.php?id={id}",
        "PATCH" => "/api_mahasiswa/patch.php?id={id}",
        "DELETE" => "/api_mahasiswa/delete.php?id={id}"
    ]
]);
?>
