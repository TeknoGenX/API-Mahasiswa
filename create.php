<?php
header("Content-Type: application/json");
include 'db.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nama) && !empty($data->jurusan)) {
    $nama = $data->nama;
    $jurusan = $data->jurusan;

    $stmt = $conn->prepare("INSERT INTO mahasiswa (nama, jurusan) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama, $jurusan);

    if ($stmt->execute()) {
        echo json_encode([
            "message" => "Mahasiswa berhasil ditambahkan",
            "data" => [
                "id" => $conn->insert_id,
                "nama" => $nama,
                "jurusan" => $jurusan
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Gagal menambah data: " . $stmt->error]);
    }
    $stmt->close();
} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap. Diperlukan 'nama' dan 'jurusan'."]);
}
?>
