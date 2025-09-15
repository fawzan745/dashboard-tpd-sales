<?php
// koneksi ke MySQL
$host = "localhost";
$db   = "sales";
$user = "root";
$pass = ""; // ganti sesuai password MySQL

$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ambil semua kolom dari tabel
$sql = "SELECT * FROM sales_data";
$result = $conn->query($sql);

$data = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row; // simpan setiap baris
    }
}

// kembalikan data sebagai JSON
header('Content-Type: application/json');
echo json_encode($data);

$conn->close();
?>
