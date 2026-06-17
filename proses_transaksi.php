<?php
// === Koneksi Database ===
$conn = new mysqli("localhost", "root", "", "db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// === Ambil data dari AJAX ===
$nomor_faktur = $_POST['nomor_faktur'];
$tanggal_beli = $_POST['Tanggal_beli'];
$total_belanja = $_POST['total_belanja'];
$total_bayar = $_POST['total_bayar'];
$kembalian = $_POST['kembalian'];
$cart = json_decode($_POST['cart'], true);

// === Simpan ke tabel transaksi (header) ===
$sql_transaksi = "INSERT INTO transaksi (nomor_faktur, tanggal_beli, total_belanja, total_bayar, kembalian)
                  VALUES ('$nomor_faktur', '$tanggal_beli', '$total_belanja', '$total_bayar', '$kembalian')";
$conn->query($sql_transaksi);

// === Simpan ke tabel rincian transaksi ===
foreach ($cart as $item) {
    $kode = $item['kode_produk'];
    $nama = $conn->real_escape_string($item['nama_produk']);
    $harga = $item['harga_jual'];
    $qty = $item['qty'];
    $total = $item['total_harga'];

    $conn->query("INSERT INTO rinci_jual (nomor_faktur, Tanggal_beli, kode_produk, nama_produk, harga_jual, qty, total_harga)
                  VALUES ('$nomor_faktur', '$tanggal_beli', '$kode', '$nama', '$harga', '$qty', '$total')");
    
    // Kurangi stok produk
    $conn->query("UPDATE produk SET stok = stok - $qty WHERE kode_produk = '$kode'");
}

echo "success";
$conn->close();
?>
