<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 

require "koneksi.php";

// Cek method
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    // Ambil parameter nama dari query string
    $nama = $_GET["nama"] ?? "";

    if ($nama === "") {
        echo json_encode([
            "status" => "error",
            "message" => "Parameter 'nama' harus diisi, contoh: ?nama=Put"
        ]);
        exit;
    }

    // Query LIKE untuk substring search
    $stmt = $conn->prepare("SELECT id_peg, nama, email, id_div 
                            FROM pegawai 
                            WHERE nama LIKE ?");
    $like = "%" . $nama . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    if (count($data) > 0) {
        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Tidak ada data yang cocok dengan '$nama'"
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gunakan method GET"
    ]);
}
