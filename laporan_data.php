<?php
$servername = "sql309.infinityfree.com";
$username = "if0_40343535";
$password = "caV5zwkRmLxSTdc";
$dbname = "if0_40343535_db_chatgpt";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<tr><td colspan='6' class='text-danger text-center'>Koneksi gagal.</td></tr>");
}

$start_date = $_POST['start_date'] ?? '';
$end_date   = $_POST['end_date'] ?? '';

if (!$start_date || !$end_date) {
    die("<tr><td colspan='6' class='text-warning text-center'>Tanggal belum dipilih.</td></tr>");
}

// Query join tabel jual dan rinci_jual
$sql = "
    SELECT 
        j.Tanggal_beli,
        j.nomor_faktur,
        r.nama_produk,
        r.harga_jual,
        r.qty,
        r.total_harga
    FROM jual j
    JOIN rinci_jual r ON j.nomor_faktur = r.nomor_faktur
    WHERE DATE(j.Tanggal_beli) BETWEEN ? AND ?
    ORDER BY j.Tanggal_beli DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['Tanggal_beli']}</td>
                <td>{$row['nomor_faktur']}</td>
                <td>{$row['nama_produk']}</td>
                <td>Rp " . number_format($row['harga_jual'], 0, ',', '.') . "</td>
                <td>{$row['qty']}</td>
                <td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6' class='text-center text-muted'>Tidak ada data penjualan pada rentang tanggal tersebut.</td></tr>";
}

$conn->close();
?>
