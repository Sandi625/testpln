<?php
// koneksi.php
$host     = "localhost";
$user     = "root";       // ganti sesuai user MySQL
$password = "";           // ganti sesuai password MySQL
$database = "sandi_permadi_2025"; // nama database

$conn = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die(json_encode([
        "status" => "error",
        "message" => "Koneksi gagal: " . $conn->connect_error
    ]));
}
?>
