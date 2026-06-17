<?php
// Koneksi ke database
$servername = "sql309.infinityfree.com";
    $db_username = "if0_40343535";
    $db_password = "caV5zwkRmLxSTdc";
    $dbname = "if0_40343535_db_chatgpt"; // Nama database sesuai permintaan kamu

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi gagal: " . $conn->connect_error]));
}

// Ambil parameter halaman dan limit dari AJAX
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Ambil data produk
$sql = "SELECT id_produk, kode_produk, nama_produk, kategori, harga_beli, harga_jual, stok, satuan 
        FROM produk 
        ORDER BY id_produk DESC 
        LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Menyimpan hasil ke array
$produk = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produk[] = $row;
    }
}

// Hitung total data untuk pagination
$total_result = $conn->query("SELECT COUNT(*) AS total FROM produk");
$total_row = $total_result->fetch_assoc();
$total = $total_row['total'];
$total_pages = ceil($total / $limit);

// Kirim data dalam format JSON
header('Content-Type: application/json');
echo json_encode([
    "data" => $produk,
    "total_pages" => $total_pages
]);

$conn->close();
?>
