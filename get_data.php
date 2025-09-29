<?php
header('Content-Type: application/json');
require_once "koneksi.php";

$sql = "SELECT p.id_peg, p.nama, p.email, d.nama_div, d.anggaran 
        FROM pegawai p 
        JOIN divisi d ON p.id_div = d.id_div";

$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode([
    "status" => "success",
    "jumlah" => count($data),
    "data"   => $data
], JSON_PRETTY_PRINT);

$conn->close();
?>
