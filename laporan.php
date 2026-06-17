<?php 
// Tidak ada pemrosesan langsung di file ini
// Hanya tampilan + AJAX untuk load data dari laporan_data.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding: 30px;
        }
        .table-responsive {
            margin-top: 20px;
        }
        table {
            width: 100%;
        }
        th {
            background-color: #0d6efd;
            color: white;
            text-align: center;
        }
        td {
            text-align: center;
            vertical-align: middle;
        }
        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <h2 class="mb-4 text-center fw-bold">📊 Laporan Penjualan</h2>

        <!-- Form Filter -->
        <div class="filter-card">
            <form id="filterForm" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Dari Tanggal:</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Sampai Tanggal:</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" required>
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-50">Tampilkan</button>
                    <!-- 🔽 Tombol tambahan -->
                    <button type="button" id="btnPdf" class="btn btn-danger w-50">Simpan ke PDF</button>
                </div>
            </form>
        </div>

        <!-- Tabel Laporan -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped mt-4">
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
                <tbody id="laporanData">
                    <tr>
                        <td colspan="6" class="text-center text-muted">Silakan pilih rentang tanggal untuk menampilkan data.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- JQuery & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- Tombol Back to Dashboard -->
    <div class="text-center mb-4">
        <a href="dashboard.php" class="btn btn-back-dashboard">
            🔙 Kembali ke Dashboard
        </a>
    </div>
    <script>
        // Ketika form dikirim
        $("#filterForm").on("submit", function(e) {
            e.preventDefault();
            let start = $("#start_date").val();
            let end   = $("#end_date").val();

            if (!start || !end) {
                alert("Mohon isi kedua tanggal!");
                return;
            }

            // Load data menggunakan AJAX
            $.ajax({
                url: "laporan_data.php",
                method: "POST",
                data: { start_date: start, end_date: end },
                dataType: "html",
                beforeSend: function() {
                    $("#laporanData").html(`
                        <tr>
                            <td colspan="6" class="text-center text-secondary">Memuat data...</td>
                        </tr>
                    `);
                },
                success: function(response) {
                    $("#laporanData").html(response);
                },
                error: function() {
                    $("#laporanData").html(`
                        <tr>
                            <td colspan="6" class="text-center text-danger">Terjadi kesalahan saat memuat data.</td>
                        </tr>
                    `);
                }
            });
        });

        // Tombol Simpan ke PDF
        $("#btnPdf").on("click", function() {
            const start = $("#start_date").val();
            const end = $("#end_date").val();
            if (!start || !end) {
                alert("Silakan pilih rentang tanggal terlebih dahulu!");
                return;
            }
            // Buka halaman cetak PDF
            window.open("laporan_pdf.php?start_date=" + start + "&end_date=" + end, "_blank");
        });
    </script>

</body>
</html>
