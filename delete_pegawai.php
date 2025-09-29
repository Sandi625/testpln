<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: DELETE, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require "koneksi.php";

// Cek method
$method = $_SERVER["REQUEST_METHOD"];

if ($method === "DELETE") {
    // Ambil input JSON dari body
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || !isset($data["id_peg"])) {
        echo json_encode([
            "status" => "error",
            "message" => "id_peg harus dikirim dalam JSON"
        ]);
        exit;
    }

    $id_peg = $data["id_peg"];

    // Query hapus
    $stmt = $conn->prepare("DELETE FROM pegawai WHERE id_peg = ?");
    $stmt->bind_param("i", $id_peg);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "status" => "success",
                "message" => "Data pegawai berhasil dihapus"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Data dengan id_peg $id_peg tidak ditemukan"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus data: " . $conn->error
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Method tidak diizinkan, gunakan DELETE"
    ]);
}
