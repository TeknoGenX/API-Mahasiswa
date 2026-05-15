<?php
header("Content-Type: application/json");
include 'db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(["message" => "Mahasiswa dengan ID $id telah dihapus"]);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Mahasiswa dengan ID $id tidak ditemukan"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Gagal menghapus data: " . $stmt->error]);
    }
    $stmt->close();
} else {
    http_response_code(400);
    echo json_encode(["message" => "Parameter id tidak ditemukan di URL."]);
}
?>
