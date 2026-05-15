<?php
$host = "localhost";
$user = "mahasiswa_user";
$pass = "password123";
$dbname = "db_mahasiswa";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die(json_encode(["message" => "Koneksi gagal: " . $conn->connect_error]));
}
?>
