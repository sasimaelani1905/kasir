<?php
// api_products.php
header('Content-Type: application/json; charset=utf-8');

// koneksi
$mysqli = new mysqli('localhost','root','','db_chatgpt');
if ($mysqli->connect_errno) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// hitung total
$resTotal = $mysqli->query("SELECT COUNT(*) AS total FROM produk");
$totalRow = $resTotal->fetch_assoc();
$total = (int)$totalRow['total'];
$total_pages = (int)ceil($total / $limit);

// ambil data produk (order by id desc)
$stmt = $mysqli->prepare("SELECT id_produk, kode_produk, nama_produk, kategori, harga_beli, harga_jual, stok, satuan FROM produk ORDER BY id_produk DESC LIMIT ?, ?");
$stmt->bind_param('ii', $start, $limit);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    // cast numeric types
    $row['harga_beli'] = (float)$row['harga_beli'];
    $row['harga_jual'] = (float)$row['harga_jual'];
    $row['stok'] = (int)$row['stok'];
    $products[] = $row;
}

echo json_encode([
    'page' => $page,
    'limit' => $limit,
    'total' => $total,
    'total_pages' => $total_pages,
    'products' => $products
], JSON_UNESCAPED_UNICODE);
