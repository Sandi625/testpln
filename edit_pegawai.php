<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: PUT, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require "koneksi.php";

// Cek method
$method = $_SERVER["REQUEST_METHOD"];

if ($method === "PUT") {
    // Ambil input JSON dari body
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode([
            "status" => "error",
            "message" => "Data JSON tidak valid"
        ]);
        exit;
    }

    // Ambil field dari JSON
    $id_peg = $data["id_peg"] ?? null;
    $nama   = $data["nama"] ?? null;
    $email  = $data["email"] ?? null;
    $id_div = $data["id_div"] ?? null;

    if (!$id_peg || !$nama || !$email || !$id_div) {
        echo json_encode([
            "status" => "error",
            "message" => "Semua field harus diisi"
        ]);
        exit;
    }

    // Query update
    $stmt = $conn->prepare("UPDATE pegawai SET nama=?, email=?, id_div=? WHERE id_peg=?");
    $stmt->bind_param("ssii", $nama, $email, $id_div, $id_peg);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Data pegawai berhasil diperbarui"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal update data: " . $conn->error
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Method tidak diizinkan, gunakan PUT"
    ]);
}
