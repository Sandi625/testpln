<?php
// index.php
header('Content-Type: application/json');

// include koneksi
require_once "koneksi.php";

// kalau ada parameter ?table=pegawai atau ?table=divisi
$table = isset($_GET['table']) ? $_GET['table'] : 'pegawai';

if ($table == "pegawai") {
    $sql = "SELECT 
                p.id_peg, 
                p.nama, 
                p.email, 
                p.id_div,
                d.nama_div, 
                d.anggaran 
            FROM pegawai p 
            INNER JOIN divisi d ON p.id_div = d.id_div";
} elseif ($table == "divisi") {
    $sql = "SELECT id_div, nama_div, anggaran FROM divisi";
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Tabel tidak dikenali!"
    ]);
    exit();
}

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => "Query gagal: " . $conn->error
    ]);
    exit();
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "jumlah" => count($data),
    "data"   => $data
], JSON_PRETTY_PRINT);

$conn->close();
?>
