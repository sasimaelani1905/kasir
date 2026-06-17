<?php
// ===============================
// KONFIGURASI DATABASE
// ===============================
$servername = "sql309.infinityfree.com";
    $db_username = "if0_40343535";
    $db_password = "caV5zwkRmLxSTdc";
    $dbname = "if0_40343535_db_chatgpt"; // Nama database sesuai permintaan kamu

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi gagal: " . $conn->connect_error]));
}

// ===============================
// AMBIL DATA DARI AJAX
// ===============================
$nomor_faktur  = $_POST['nomor_faktur'];
$Tanggal_beli  = $_POST['Tanggal_beli'];
$total_belanja = $_POST['total_belanja'];
$total_bayar   = $_POST['total_bayar'];
$kembalian     = $_POST['kembalian'];
$cart          = json_decode($_POST['cart'], true);

// Pastikan data valid
if (!$nomor_faktur || !$Tanggal_beli || empty($cart)) {
    die(json_encode(["status" => "error", "message" => "Data transaksi tidak lengkap."]));
}

// ===============================
// MULAI TRANSAKSI DATABASE
// ===============================
$conn->begin_transaction();

try {
    // ===============================
    // 1️⃣ SIMPAN DATA KE TABEL JUAL
    // ===============================
    $stmt_jual = $conn->prepare("
        INSERT INTO jual (nomor_faktur, Tanggal_beli, total_belanja, total_bayar, kembalian)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt_jual->bind_param("ssddd", $nomor_faktur, $Tanggal_beli, $total_belanja, $total_bayar, $kembalian);
    $stmt_jual->execute();

    // ===============================
    // 2️⃣ SIMPAN DATA DETAIL KE TABEL RINCI_JUAL
    // ===============================
    $stmt_rinci = $conn->prepare("
        INSERT INTO rinci_jual (nomor_faktur, kode_produk, nama_produk, harga_modal, harga_jual, qty, total_harga, untung)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    foreach ($cart as $item) {
        $kode_produk = $item['kode_produk'];
        $nama_produk = $item['nama_produk'];
        $harga_jual  = $item['harga_jual'];
        $qty         = $item['qty'];
        $total_harga = $item['total_harga'];

        // Ambil harga_modal dari tabel produk
        $modal_query = $conn->prepare("SELECT harga_beli FROM produk WHERE kode_produk = ?");
        $modal_query->bind_param("s", $kode_produk);
        $modal_query->execute();
        $modal_result = $modal_query->get_result()->fetch_assoc();
        $harga_modal  = $modal_result ? $modal_result['harga_beli'] : 0;

        // Hitung untung
        $untung = ($harga_jual - $harga_modal) * $qty;

        // Simpan ke rinci_jual
        $stmt_rinci->bind_param("sssddidd", $nomor_faktur, $kode_produk, $nama_produk, $harga_modal, $harga_jual, $qty, $total_harga, $untung);
        $stmt_rinci->execute();

        // Kurangi stok produk
        $update_stok = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE kode_produk = ?");
        $update_stok->bind_param("is", $qty, $kode_produk);
        $update_stok->execute();
    }

    // ===============================
    // 3️⃣ SELESAIKAN TRANSAKSI
    // ===============================
    $conn->commit();

    echo json_encode(["status" => "success", "message" => "Transaksi berhasil disimpan."]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan transaksi: " . $e->getMessage()]);
}

// Tutup koneksi
$conn->close();
?>
