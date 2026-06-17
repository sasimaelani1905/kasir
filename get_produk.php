<?php
$conn = new mysqli("localhost", "root", "", "db_chatgpt");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

$q = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT $limit OFFSET $offset");
$data = [];
while ($r = $q->fetch_assoc()) $data[] = $r;

$total = $conn->query("SELECT COUNT(*) AS total FROM produk")->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);

echo json_encode([
    "data" => $data,
    "total_pages" => $total_pages
]);
?>
