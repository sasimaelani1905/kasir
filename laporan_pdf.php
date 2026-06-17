<?php
// === Panggil Dompdf manual ===
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// === Koneksi ke database ===
$conn = new mysqli("sql309.infinityfree.com", "if0_40343535", "caV5zwkRmLxSTdc", "if0_40343535_db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// === Ambil rentang tanggal dari GET ===
$start = $_GET['start_date'] ?? '';
$end   = $_GET['end_date'] ?? '';

if (!$start || !$end) {
    die("Tanggal belum dipilih!");
}

// === Pastikan format tanggal sesuai dengan di database ===
// Jika field Tanggal_beli di database bertipe DATE, pastikan formatnya YYYY-MM-DD
$start = date('Y-m-d', strtotime($start));
$end   = date('Y-m-d', strtotime($end));

// === Ambil data laporan ===
$sql = "SELECT Tanggal_beli, nomor_faktur, nama_produk, harga_jual, qty, total_harga 
        FROM rinci_jual 
        WHERE DATE(Tanggal_beli) BETWEEN '$start' AND '$end'
        ORDER BY Tanggal_beli ASC";

$result = $conn->query($sql);

// === Tambahkan pengecekan agar tahu SQL-nya benar ===
if (!$result) {
    die("Query error: " . $conn->error);
}

// === HTML untuk PDF ===
$html = '
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    h2 { text-align: center; color: #0d6efd; margin-bottom: 5px; }
    p { text-align: center; margin-top: 0; font-size: 11px; color: #555; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #888; padding: 8px; text-align: center; }
    th { background-color: #0d6efd; color: white; }
</style>

<h2>Laporan Penjualan</h2>
<p>Periode: '.htmlspecialchars($start).' s/d '.htmlspecialchars($end).'</p>

<table>
<thead>
<tr>
    <th>Tanggal Beli</th>
    <th>Nomor Faktur</th>
    <th>Nama Produk</th>
    <th>Harga Jual</th>
    <th>Qty</th>
    <th>Total Harga</th>
</tr>
</thead>
<tbody>';

$total_semua = 0;
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $total_semua += $row['total_harga'];
        $html .= '
        <tr>
            <td>'.$row['Tanggal_beli'].'</td>
            <td>'.$row['nomor_faktur'].'</td>
            <td>'.$row['nama_produk'].'</td>
            <td>Rp '.number_format($row['harga_jual'], 0, ',', '.').'</td>
            <td>'.$row['qty'].'</td>
            <td>Rp '.number_format($row['total_harga'], 0, ',', '.').'</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="6">Tidak ada data pada periode ini.</td></tr>';
}

$html .= '
<tr>
    <th colspan="5">Total Penjualan</th>
    <th>Rp '.number_format($total_semua, 0, ',', '.').'</th>
</tr>
</tbody>
</table>';

// === Buat objek Dompdf ===
$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Render HTML ke PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// === Simpan otomatis ke folder Dokumen ===
$folder = 'C:/Users/user/Documents';
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

$path_simpan = $folder . '/laporan_penjualan_' . $start . '_' . $end . '.pdf';
file_put_contents($path_simpan, $dompdf->output());

// === (Opsional) tampilkan ke browser juga ===
$dompdf->stream("laporan_penjualan_{$start}_{$end}.pdf", ["Attachment" => true]);

echo "✅ Laporan berhasil disimpan ke: <b>$path_simpan</b>";
exit;
?>
