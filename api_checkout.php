<?php
// api_checkout.php
header('Content-Type: application/json; charset=utf-8');

// Baca JSON body
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// ambil field
$nomor_faktur = $input['nomor_faktur'] ?? null;
$tanggal = $input['tanggal'] ?? date('Y-m-d');
$total = isset($input['total']) ? (float)$input['total'] : 0;
$total_bayar = isset($input['total_bayar']) ? (float)$input['total_bayar'] : 0;
$kembalian = isset($input['kembalian']) ? (float)$input['kembalian'] : 0;
$items = $input['items'] ?? [];

if (!$nomor_faktur || !$items || !is_array($items)) {
    echo json_encode(['success' => false, 'message' => 'Data transaksi tidak lengkap']);
    exit;
}

$mysqli = new mysqli('localhost','root','','db_chatgpt');
if ($mysqli->connect_errno) {
    echo json_encode(['success' => false, 'message' => 'Koneksi DB gagal']);
    exit;
}

// mulai transaction
$mysqli->begin_transaction();

try {
    // insert ke tabel jual
    $stmt = $mysqli->prepare("INSERT INTO jual (nomor_faktur, tanggal, total) VALUES (?, ?, ?)");
    $stmt->bind_param('ssd', $nomor_faktur, $tanggal, $total);
    if (!$stmt->execute()) throw new Exception('Gagal insert jual: '.$stmt->error);
    $stmt->close();

    // insert ke rinci_jual untuk tiap item
    $stmt2 = $mysqli->prepare("INSERT INTO rinci_jual (nomor_faktur, kode_produk, nama_produk, harga_modal, harga_jual, qty, total_harga, untung) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($items as $it) {
        // ambil fields, fallback jika tidak ada
        $kode = $it['kode_produk'] ?? '';
        $nama = $it['nama_produk'] ?? '';
        $harga_modal = isset($it['harga_modal']) ? (float)$it['harga_modal'] : 0;
        $harga_jual = isset($it['harga_jual']) ? (float)$it['harga_jual'] : 0;
        $qty = isset($it['qty']) ? (int)$it['qty'] : 0;
        $total_harga = isset($it['total_harga']) ? (float)$it['total_harga'] : 0;
        $untung = isset($it['untung']) ? (float)$it['untung'] : ($harga_jual - $harga_modal) * $qty;

        $stmt2->bind_param('sssddidd', $nomor_faktur, $kode, $nama, $harga_modal, $harga_jual, $qty, $total_harga, $untung);
        if (!$stmt2->execute()) throw new Exception('Gagal insert rinci_jual: '.$stmt2->error);

        // update stok di tabel produk (kurangi stok)
        $stmt3 = $mysqli->prepare("UPDATE produk SET stok = stok - ? WHERE kode_produk = ?");
        $stmt3->bind_param('is', $qty, $kode);
        if (!$stmt3->execute()) {
            // jika gagal update stok, rollback
            throw new Exception('Gagal update stok: '.$stmt3->error);
        }
        $stmt3->close();
    }
    $stmt2->close();

    // commit
    $mysqli->commit();

    echo json_encode(['success' => true, 'message' => 'Transaksi disimpan']);
} catch (Exception $e) {
    $mysqli->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
