<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();

// Pastikan form dikirim lewat POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (empty($email) || empty($password)) {
        echo "<script>alert('Email dan password wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Koneksi ke database
    $conn = new mysqli("sql309.infinityfree.com", "if0_40343535", "caV5zwkRmLxSTdc", "if0_40343535_db_chatgpt");

    if ($conn->connect_error) {
        die("<script>alert('Koneksi database gagal!'); window.history.back();</script>");
    }

    // Cek apakah email terdaftar
    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Simpan sesi login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            // Arahkan ke dashboard
            echo "<script>alert('Login berhasil!'); window.location='dashboard.php';</script>";
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!'); window.history.back();</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Akses tidak sah!'); window.location='login.php';</script>";
}
?>
