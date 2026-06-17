<?php
session_start();
// Proteksi sederhana: jika belum login, arahkan ke login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ButterflyBite</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font (Google Fonts untuk nuansa lucu dan lembut) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Quicksand:wght@500&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #d8efff, #b8dbff, #f0f8ff);
            font-family: 'Quicksand', sans-serif;
            color: #333;
            min-height: 100vh;
        }

        /* Navbar lucu */
        .navbar {
            background: linear-gradient(90deg, #8ecae6, #219ebc, #8ecae6);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.6rem;
            color: #ffffff !important;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }
        .navbar img {
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 0 6px rgba(255,255,255,0.6);
        }
        .btn-light {
            border-radius: 20px;
            font-weight: 500;
        }

        /* Card menu */
        .menu-card {
            background-color: #ffffff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }
        .menu-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 10px;
            display: block;
            transition: transform 0.3s;
        }
        .menu-card:hover .menu-icon {
            transform: rotate(8deg) scale(1.05);
        }
        h4 {
            color: #2a6f97;
            font-weight: 600;
            font-size: 1.2rem;
        }

        /* Tambahan lucu */
        .container {
            margin-top: 70px !important;
        }
        .menu-card {
            background: linear-gradient(145deg, #ffffff, #d7ebff);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid d-flex justify-content-center position-relative">
    <!-- Logo + Nama Brand -->
    <span class="navbar-brand d-flex align-items-center mx-auto">
         <img src="icon/icon_aplikasi_kasir.png" alt="Logo" width="40" height="40" class="me-2">
      ButterflyBite
    </span>

    <!-- Tombol Logout (tetap di kanan) -->
    <div class="d-flex position-absolute end-0 me-3">
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Tambahan CSS -->
<style>
  .navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
  }
  .navbar img {
    border-radius: 50%;
    object-fit: cover;
  }
</style>

<div class="container mt-5">
  <div class="row justify-content-center text-center">
    <!-- Tombol Produk -->
    <div class="col-md-3 mb-3">
      <a href="produk.php" class="text-decoration-none">
        <div class="card menu-card p-4 h-70">
          <!-- Ganti src dengan ikon produk yang kamu pilih -->
          <img src="icon/icon_produk.png" alt="Produk" class="menu-icon img-fluid">
          <h4 class="mt-6">Produk</h4>
        </div>
      </a>
    </div>
    <!-- Tombol Kasir -->
    <div class="col-md-3 mb-3">
      <a href="kasir.php" class="text-decoration-none">
        <div class="card menu-card p-4 h-70">
          <!-- Ikon kasir yang bisa kamu gunakan -->
          <img src="icon/icon_kasirr.png" alt="Kasir" class="menu-icon img-fluid">
          <h4 class="mt-6">Kasir</h4>
        </div>
      </a>
    </div>
    <!-- Tombol Laporan -->
    <div class="col-md-3 mb-3">
      <a href="laporan.php" class="text-decoration-none">
        <div class="card menu-card p-4 h-70">
          <!-- Ganti src dengan ikon laporan yang cocok -->
          <img src="icon/icon_laporan.jpg" alt="Laporan" class="menu-icon img-fluid">
          <h4 class="mt-6">Laporan</h4>
        </div>
      </a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
