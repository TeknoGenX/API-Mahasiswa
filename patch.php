<?php
header("Content-Type: application/json");
include 'db.php';

$id = $_GET['id'] ?? null;
$data = json_decode(file_get_contents("php://input"));

if ($id) {
    $fields = [];
    $types = "";
    $values = [];

    if (isset($data->nama)) {
        $fields[] = "nama=?";
        $types .= "s";
        $values[] = $data->nama;
    }
    if (isset($data->jurusan)) {
        $fields[] = "jurusan=?";
        $types .= "s";
        $values[] = $data->jurusan;
    }

    if (!empty($fields)) {
        $sql = "UPDATE mahasiswa SET " . implode(", ", $fields) . " WHERE id=?";
        $types .= "i";
        $values[] = $id;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    "message" => "Data mahasiswa berhasil diperbarui sebagian (PATCH)",
                    "data" => $data
                ]);
            } else {
                echo json_encode(["message" => "Tidak ada data yang diubah atau ID tidak ditemukan"]);
            }
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Gagal memperbarui data: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Tidak ada data yang dikirim untuk diperbarui."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Parameter id tidak ditemukan di URL."]);
}
?>
