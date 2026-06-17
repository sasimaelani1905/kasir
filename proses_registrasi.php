<?php
// --- PROSES REGISTRASI PENGGUNA BARU ---

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Ambil data dari form dengan filter sederhana
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    // Validasi input
    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Enkripsi password agar aman
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // --- KONFIGURASI DATABASE ---
    $servername = "sql309.infinityfree.com";
    $db_username = "if0_40343535";
    $db_password = "caV5zwkRmLxSTdc";
    $dbname = "if0_40343535_db_chatgpt"; // Nama database sesuai permintaan kamu


    // Membuat koneksi
    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    // Cek koneksi
    if ($conn->connect_error) {
        die("<script>alert('Koneksi ke database gagal: " . $conn->connect_error . "'); window.history.back();</script>");
    }

    // Cek apakah email sudah digunakan
    $check_query = "SELECT * FROM users WHERE email = '$email'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        echo "<script>alert('Email sudah terdaftar! Gunakan email lain.'); window.history.back();</script>";
        $conn->close();
        exit;
    }

    // Simpan data pengguna ke tabel
    $sql = "INSERT INTO users (username, email, password) 
            VALUES ('$username', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan data.'); window.history.back();</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Akses tidak sah!'); window.location='registrasi.php';</script>";
}
?>
