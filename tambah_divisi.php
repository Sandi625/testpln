<?php
// tambah_divisi.php
header("Content-Type: application/json");
require_once "koneksi.php";

// Ambil input JSON dari body request
$input = json_decode(file_get_contents("php://input"), true);

// Cek apakah input JSON valid
if (!$input) {
    echo json_encode([
        "status" => "error",
        "message" => "Input JSON tidak valid."
    ]);
    exit();
}

$results = [];
$success_count = 0;
$failed_count = 0;

// Fungsi untuk insert divisi
function insertDivisi($row, $conn) {
    global $success_count, $failed_count, $results;

    if (!isset($row['nama_div']) || !isset($row['anggaran'])) {
        $results[] = [
            "status" => "error",
            "message" => "Data tidak lengkap (wajib ada nama_div & anggaran)",
            "data" => $row
        ];
        $failed_count++;
        return;
    }

    $nama_div = $conn->real_escape_string($row['nama_div']);
    $anggaran = (float)$row['anggaran'];

    // ✅ Cek apakah nama_div sudah ada
    $check = $conn->query("SELECT id_div FROM divisi WHERE nama_div = '$nama_div'");
    if ($check && $check->num_rows > 0) {
        $results[] = [
            "status" => "error",
            "message" => "Divisi '$nama_div' sudah ada",
            "data" => $row
        ];
        $failed_count++;
        return;
    }

    $sql = "INSERT INTO divisi (nama_div, anggaran) VALUES ('$nama_div', '$anggaran')";
    if ($conn->query($sql) === TRUE) {
        $results[] = [
            "status" => "success",
            "message" => "Divisi berhasil ditambahkan",
            "insert_id" => $conn->insert_id,
            "data" => $row
        ];
        $success_count++;
    } else {
        $results[] = [
            "status" => "error",
            "message" => "Gagal menambahkan divisi: " . $conn->error,
            "data" => $row
        ];
        $failed_count++;
    }
}

// === Multiple insert ===
if (isset($input[0])) {
    foreach ($input as $row) {
        insertDivisi($row, $conn);
    }
} else {
    // === Single insert ===
    insertDivisi($input, $conn);
}

$conn->close();

echo json_encode([
    "status" => "completed",
    "success_count" => $success_count,
    "failed_count" => $failed_count,
    "results" => $results
], JSON_PRETTY_PRINT);
