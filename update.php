<?php
header("Content-Type: application/json");
include 'db.php';

$id = $_GET['id'] ?? null;
$data = json_decode(file_get_contents("php://input"));

if ($id && !empty($data->nama) && !empty($data->jurusan)) {
    $stmt = $conn->prepare("UPDATE mahasiswa SET nama=?, jurusan=? WHERE id=?");
    $stmt->bind_param("ssi", $data->nama, $data->jurusan, $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "message" => "Data mahasiswa berhasil diperbarui (PUT)",
                "data" => ["id" => $id, "nama" => $data->nama, "jurusan" => $data->jurusan]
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
    echo json_encode(["message" => "Parameter tidak lengkap. Diperlukan 'id' di URL, serta 'nama' dan 'jurusan' di body."]);
}
?>
