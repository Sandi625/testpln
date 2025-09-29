<?php
// ✅ tambahkan ini untuk atasi CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once "koneksi.php";

$sql = "SELECT id_peg, nama_pegawai AS nama, email, nama_div, anggaran 
        FROM view_divisi_pegawai";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$conn->close();

echo json_encode($data);
?>
