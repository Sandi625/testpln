<?php
// tambah_data.php
header("Content-Type: application/json");
require_once "koneksi.php";

// Ambil input JSON dari body request
$input = json_decode(file_get_contents("php://input"), true);

// Pastikan input berupa array
if (!is_array($input) || empty($input)) {
    echo json_encode([
        "status" => "error",
        "message" => "Input harus berupa array JSON dan tidak boleh kosong"
    ]);
    exit();
}

$success = 0;
$failed  = 0;
$errors  = [];

foreach ($input as $row) {
    if (!isset($row['nama']) || !isset($row['email']) || !isset($row['id_div'])) {
        $failed++;
        $errors[] = "Data tidak lengkap: " . json_encode($row);
        continue;
    }

    $nama   = $conn->real_escape_string($row['nama']);
    $email  = $conn->real_escape_string($row['email']);
    $id_div = (int)$row['id_div'];

    // ✅ Cek apakah id_div ada di tabel divisi
    $checkDiv = $conn->query("SELECT id_div FROM divisi WHERE id_div = $id_div");
    if ($checkDiv->num_rows === 0) {
        $failed++;
        $errors[] = "Divisi dengan id_div $id_div tidak ditemukan untuk {$nama}";
        continue;
    }

    // Insert data pegawai
    $sql = "INSERT INTO pegawai (nama, email, id_div) VALUES ('$nama', '$email', '$id_div')";
    
    if ($conn->query($sql) === TRUE) {
        $success++;
    } else {
        $failed++;
        $errors[] = "Gagal insert {$nama}: " . $conn->error;
    }
}

echo json_encode([
    "status"  => "done",
    "success" => $success,
    "failed"  => $failed,
    "errors"  => $errors
], JSON_PRETTY_PRINT);

$conn->close();
?>
