<?php
// --- Koneksi ke Database ---
$conn = new mysqli("sql309.infinityfree.com", "if0_40343535", "caV5zwkRmLxSTdc", "if0_40343535_db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// --- Proses Hapus Produk ---
if (isset($_GET['delete'])) {
    $id_hapus = intval($_GET['delete']);
    
   if (isset($_GET['delete'])) {
    $id_hapus = intval($_GET['delete']);

    // Ambil kode_produk dulu
    $result_produk = $conn->query("SELECT kode_produk FROM produk WHERE id_produk = $id_hapus");
    if ($result_produk->num_rows > 0) {
        $kode_produk = $result_produk->fetch_assoc()['kode_produk'];

        // Cek apakah produk digunakan di tabel rinci_jual
        $cek_rinci = $conn->query("SELECT COUNT(*) AS total FROM rinci_jual WHERE kode_produk = '$kode_produk'");
        $total_rinci = $cek_rinci->fetch_assoc()['total'];

        if ($total_rinci > 0) {
            echo "<script>alert('❌ Produk tidak dapat dihapus karena sudah pernah digunakan dalam transaksi penjualan!');</script>";
        } else {
            $conn->query("DELETE FROM produk WHERE id_produk = $id_hapus");
            echo "<script>alert('✅ Produk berhasil dihapus!'); window.location='".$_SERVER['PHP_SELF']."';</script>";
        }
    }
}

$conn->query("DELETE FROM produk WHERE id_produk = $id_hapus");
echo "<script>alert('Produk berhasil dihapus, meskipun pernah digunakan dalam transaksi!'); window.location='".$_SERVER['PHP_SELF']."';</script>";

    
}


// --- Proses Simpan Data ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_produk = htmlspecialchars($_POST['kode_produk']);
    $nama_produk = htmlspecialchars($_POST['nama_produk']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $harga_beli = htmlspecialchars($_POST['harga_beli']);
    $harga_jual = htmlspecialchars($_POST['harga_jual']);
    $stok = htmlspecialchars($_POST['stok']);
    $satuan = htmlspecialchars($_POST['satuan']);

    $sql = "INSERT INTO produk (kode_produk, nama_produk, kategori, harga_beli, harga_jual, stok, satuan) 
            VALUES ('$kode_produk', '$nama_produk', '$kategori', '$harga_beli', '$harga_jual', '$stok', '$satuan')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Produk berhasil ditambahkan!');</script>";
    } else {
        echo "<script>alert('Gagal menambahkan produk!');</script>";
    }
}

// --- Pagination ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil data produk
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where = ($filter != 'semua') ? "WHERE kategori = '$filter'" : '';

$result = $conn->query("SELECT * FROM produk $where ORDER BY id_produk DESC LIMIT $limit OFFSET $offset");
$total_data = $conn->query("SELECT COUNT(*) AS total FROM produk $where")->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);


// Hitung total halaman
$total_data = $conn->query("SELECT COUNT(*) AS total FROM produk")->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Produk - Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 🌈 Tambahan Gaya Lucu & Aesthetic Baby Blue -->
    <style>
        body {
            background: linear-gradient(180deg, #d7efff 0%, #ffffff 100%);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        h2, h4 {
            color: #4a6fa5;
        }

        .card {
            background-color: #f9fcff;
            border: 2px solid #a8d8ff;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(173, 216, 230, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(150, 200, 255, 0.5);
        }

        .toggle-btn {
            background-color: #89cff0;
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 20px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .toggle-btn:hover {
            background-color: #6db8e0;
            transform: scale(1.05);
        }

        .btn-success {
            background-color: #8ed1fc;
            border: none;
            font-weight: bold;
            color: #fff;
            border-radius: 20px;
        }

        .btn-success:hover {
            background-color: #6cb8eb;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background-color: #aee2ff;
            color: #003366;
        }

        .table tbody tr:hover {
            background-color: #e3f4ff;
        }

        .page-link {
            color: #4a6fa5;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .page-item.active .page-link {
            background-color: #89cff0;
            border-color: #89cff0;
            color: white;
        }

        .page-link:hover {
            background-color: #d0ebff;
            color: #003366;
        }

        label {
            color: #4a6fa5;
            font-weight: 500;
        }

        input, select {
            border-radius: 10px !important;
            border: 1px solid #b8e0f5 !important;
            background-color: #f9fdff !important;
        }

        /* Tambahan hiasan halus */
        .container {
            border-radius: 20px;
            padding: 20px;
        }

        #toggleButton.btn-danger {
            background-color: #ffb6c1 !important;
        }

        /* 🌸 Tombol Filter Kategori */
        .btn-category {
            background-color: #aee2ff;
            border: none;
            color: #004080;
            font-weight: 600;
            border-radius: 25px;
            padding: 8px 20px;
            margin: 5px;
            box-shadow: 0 3px 8px rgba(100, 170, 255, 0.3);
            transition: all 0.3s ease;
        }

        .btn-category:hover {
            background-color: #7dc9ff;
            transform: scale(1.08);
        }

        .btn-category.active {
            background-color: #4a6fa5;
            color: white;
            box-shadow: 0 4px 10px rgba(70, 130, 180, 0.5);
        }

        /* Tombol hapus lucu */
        .btn-hapus {
            background-color: #ffb6c1;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 15px;
            padding: 5px 15px;
            transition: 0.3s ease;
        }

        .btn-hapus:hover {
            background-color: #ff7f9c;
            transform: scale(1.05);
        }


    </style>
</head>

<body>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4 fw-bold">✨ Manajemen Produk ✨</h2>

    <!-- Tombol Tampilkan/Sembunyikan Form -->
    <div class="text-center">
        <button id="toggleButton" class="btn btn-primary toggle-btn" onclick="toggleForm()">Input Produk</button>
    </div>

    <!-- Form Input Produk -->
    <div id="formContainer" class="card p-4 mb-4" style="display: none;">
        <h4 class="mb-3 text-center">🛍️ Form Input Produk</h4>
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                        <option value="cemilan">Cemilan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Satuan</label>
                    <select name="satuan" class="form-select" required>
                        <option value="">-- Pilih Satuan --</option>
                        <option value="pcs">Pcs</option>
                        <option value="paket">Paket</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-4">💾 Simpan Produk</button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Produk -->
    <div class="card p-4">
        <h4 class="mb-3 text-center">📦 Daftar Produk</h4>
        <!-- 🔹 Tombol Filter Kategori -->
        <div class="text-center mb-4">
            <a href="?filter=semua" class="btn btn-category <?= (!isset($_GET['filter']) || $_GET['filter'] == 'semua') ? 'active' : '' ?>">🌈 Semua</a>
            <a href="?filter=makanan" class="btn btn-category <?= (isset($_GET['filter']) && $_GET['filter'] == 'makanan') ? 'active' : '' ?>">🍛 Makanan</a>
            <a href="?filter=minuman" class="btn btn-category <?= (isset($_GET['filter']) && $_GET['filter'] == 'minuman') ? 'active' : '' ?>">🧃 Minuman</a>
            <a href="?filter=cemilan" class="btn btn-category <?= (isset($_GET['filter']) && $_GET['filter'] == 'cemilan') ? 'active' : '' ?>">🍪 Cemilan</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id_produk'] ?></td>
            <td><?= htmlspecialchars($row['kode_produk']) ?></td>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td><?= htmlspecialchars(ucfirst($row['kategori'])) ?></td>
            <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?></td>
            <td><?= htmlspecialchars($row['satuan']) ?></td>

            <!-- 🗑️ Tombol Hapus -->
            <td>
                <a href="?delete=<?= $row['id_produk'] ?>" 
                   class="btn btn-danger btn-sm btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus produk ini? 😿')">
                   🗑️ Hapus
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="9" class="text-center text-muted">Belum ada produk 😿</td></tr>
<?php endif; ?>

                </tbody>
            </table>
        </div>

        <div class="text-center mt-3">
            <a href="?update_stok=true" class="btn btn-warning btn-sm">
                🔄 Perbarui Stok Otomatis
            </a>
        </div>


        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

<!-- Tombol Back to Dashboard -->
<div class="text-center mb-4">
  <a href="dashboard.php" class="btn btn-back-dashboard">
    🔙 Kembali ke Dashboard
  </a>
</div>

<!-- JavaScript Show/Hide Form -->
<script>
    function toggleForm() {
        const formContainer = document.getElementById('formContainer');
        const button = document.getElementById('toggleButton');

        if (formContainer.style.display === 'none') {
            formContainer.style.display = 'block';
            button.textContent = '❌ Sembunyikan Form';
            button.classList.remove('btn-primary');
            button.classList.add('btn-danger');
        } else {
            formContainer.style.display = 'none';
            button.textContent = '✨ Input Produk';
            button.classList.remove('btn-danger');
            button.classList.add('btn-primary');
        }
    }
</script>

</body>
</html>
