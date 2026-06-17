<?php
// Koneksi ke database
$conn = new mysqli("sql309.infinityfree.com", "if0_40343535", "caV5zwkRmLxSTdc", "if0_40343535_db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// --- Pagination untuk daftar produk ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 🔹 Tambahan: Filter kategori
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where = ($filter != 'semua') ? "WHERE kategori = '$filter'" : '';

// Ambil data produk
$result = $conn->query("SELECT * FROM produk $where ORDER BY id_produk DESC LIMIT $limit OFFSET $offset");
$total_data = $conn->query("SELECT COUNT(*) AS total FROM produk $where")->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-responsive {
            max-height: 400px;
        }
        #cartTable th, #cartTable td {
            vertical-align: middle;
        }

        /* 🎨 Tambahan tombol filter kategori */
        .btn-category {
            background-color: #cce7ff;
            border: none;
            color: #004080;
            font-weight: 600;
            border-radius: 25px;
            padding: 8px 18px;
            margin: 5px;
            transition: all 0.3s ease;
        }
        .btn-category:hover {
            background-color: #9fd0ff;
            transform: scale(1.05);
        }
        .btn-category.active {
            background-color: #4a90e2;
            color: white;
        }
    </style>
</head>
<body>
<div class="container mt-4 mb-5">
    <h2 class="text-center mb-4 fw-bold">Tampilan Kasir</h2>

    <!-- ======= Daftar Produk ======= -->
    <div class="card p-3 mb-4">
        <h4 class="text-center mb-3">Daftar Produk</h4>

        <!-- 🔹 Tambahan tombol pemisah kategori -->
        <div class="text-center mb-3">
            <a href="?filter=semua" class="btn btn-category <?= ($filter == 'semua') ? 'active' : '' ?>">🌈 Semua</a>
            <a href="?filter=makanan" class="btn btn-category <?= ($filter == 'makanan') ? 'active' : '' ?>">🍛 Makanan</a>
            <a href="?filter=minuman" class="btn btn-category <?= ($filter == 'minuman') ? 'active' : '' ?>">🧃 Minuman</a>
            <a href="?filter=cemilan" class="btn btn-category <?= ($filter == 'cemilan') ? 'active' : '' ?>">🍪 Cemilan</a>
        </div>

        <!-- 🔍 Pencarian Produk -->
        <div class="d-flex justify-content-center mb-3">
            <input type="text" id="searchProduk" class="form-control w-50" placeholder="🔍 Cari nama produk..." onkeyup="cariProduk()">
        </div>


        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['kode_produk'] ?></td>
                                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><?= ucfirst($row['kategori']) ?></td>
                                <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                                <td><?= $row['stok'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-success addToCartBtn"
                                            data-kode="<?= $row['kode_produk'] ?>"
                                            data-nama="<?= htmlspecialchars($row['nama_produk']) ?>"
                                            data-harga="<?= $row['harga_jual'] ?>"
                                            data-modal="<?= $row['harga_beli'] ?>">Add to Cart</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-muted">Tidak ada produk tersedia</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&filter=<?= $filter ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>

    <!-- ======= Cart ======= -->
    <div class="card p-3 mb-4">
        <h4 class="text-center mb-3">Keranjang Belanja</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center" id="cartTable">
                <thead class="table-warning">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Qty</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody id="cartBody">
                    <tr><td colspan="4" class="text-muted">Belum ada produk di keranjang</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ======= Pembayaran ======= -->
    <div class="card p-3">
        <h4 class="text-center mb-3">Pembayaran</h4>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Total Belanja</label>
                <input type="text" id="totalBelanja" class="form-control" readonly>
            </div>
            <div class="col-md-4">
                <label class="form-label">Total Bayar</label>
                <input type="number" id="totalBayar" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Kembalian</label>
                <input type="text" id="kembalian" class="form-control" readonly>
            </div>
        </div>
        <div class="text-center mt-4">
            <button id="btnBayar" class="btn btn-primary px-5">Bayar</button>
        </div>
    </div>
</div>

<!-- Tombol Back to Dashboard -->
<div class="text-center mb-4">
  <a href="dashboard.php" class="btn btn-back-dashboard">
    🔙 Kembali ke Dashboard
  </a>
</div>

<script>
let cart = [];

// === Tambah produk ke cart ===
$(document).on('click', '.addToCartBtn', function() {
    const kode = $(this).data('kode');
    const nama = $(this).data('nama');
    const harga = parseFloat($(this).data('harga'));
    const modal = parseFloat($(this).data('modal'));

    let found = cart.find(item => item.kode_produk === kode);
    if (found) {
        found.qty += 1;
        found.total_harga = found.qty * harga;
    } else {
        cart.push({
            kode_produk: kode,
            nama_produk: nama,
            harga_modal: modal,
            harga_jual: harga,
            qty: 1,
            total_harga: harga,
            untung: harga - modal
        });
    }
    renderCart();
});

// === Tampilkan isi cart ===
function renderCart() {
    let html = '';
    let total = 0;
    if (cart.length > 0) {
        cart.forEach(item => {
            total += item.total_harga;
            html += `
                <tr>
                    <td>${item.nama_produk}</td>
                    <td>Rp ${item.harga_jual.toLocaleString()}</td>
                    <td>${item.qty}</td>
                    <td>Rp ${item.total_harga.toLocaleString()}</td>
                </tr>`;
        });
    } else {
        html = `<tr><td colspan="4" class="text-muted">Belum ada produk di keranjang</td></tr>`;
    }
    $("#cartBody").html(html);
    $("#totalBelanja").val("Rp " + total.toLocaleString());
}

// === Hitung kembalian otomatis ===
$("#totalBayar").on("input", function() {
    const total = cart.reduce((sum, item) => sum + item.total_harga, 0);
    const bayar = parseFloat($(this).val());
    const kembali = bayar - total;
    $("#kembalian").val("Rp " + (kembali > 0 ? kembali.toLocaleString() : 0));
});

// === Proses pembayaran ===
$("#btnBayar").click(function() {
    if (cart.length === 0) {
        alert("Keranjang masih kosong!");
        return;
    }

    const totalBelanja = cart.reduce((sum, item) => sum + item.total_harga, 0);
    const totalBayar = parseFloat($("#totalBayar").val());
    const kembalian = totalBayar - totalBelanja;

    if (isNaN(totalBayar) || totalBayar < totalBelanja) {
        alert("Jumlah bayar tidak cukup!");
        return;
    }

    const nomorFaktur = "FTR-" + Date.now(); // faktur unik berbasis timestamp
    const tanggal = new Date().toISOString().split('T')[0];

    $.ajax({
        url: "proses_transaksi.php",
        method: "POST",
        data: {
            nomor_faktur: nomorFaktur,
            Tanggal_beli: tanggal,
            total_belanja: totalBelanja,
            total_bayar: totalBayar,
            kembalian: kembalian,
            cart: JSON.stringify(cart)
        },
        success: function(res) {
            alert("Transaksi berhasil disimpan!");
            cart = [];
            renderCart();
            $("#totalBayar").val('');
            $("#kembalian").val('');
            $("#totalBelanja").val('');
        },
        error: function() {
            alert("Terjadi kesalahan saat menyimpan transaksi.");
        }
        
    });
});

// === Fitur pencarian produk (tanpa ubah query SQL) ===
function cariProduk() {
    let input = $("#searchProduk").val().toLowerCase();
    $("table tbody tr").filter(function() {
        let nama = $(this).find("td:nth-child(2)").text().toLowerCase();
        $(this).toggle(nama.indexOf(input) > -1);
    });
}

</script>
</body>
</html>
