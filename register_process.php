<?php
require 'includes/db.php';

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari form
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    // 2. Validasi dasar (pastikan tidak kosong)
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Semua field (kecuali alamat) wajib diisi.";
        header("Location: register.php");
        exit();
    }

    // 3. Cek apakah username atau email sudah ada
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error_message'] = "Username atau Email sudah terdaftar.";
        $stmt->close();
        header("Location: register.php");
        exit();
    }
    $stmt->close();

    // 4. Hash password untuk keamanan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 5. Masukkan data user baru ke database menggunakan prepared statement
    $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $full_name, $username, $email, $hashed_password, $address);

    // 6. Eksekusi dan berikan feedback
    if ($stmt->execute()) {
        // Jika berhasil, arahkan ke halaman login dengan pesan sukses
        $_SESSION['success_message'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: login.php");
        exit();
    } else {
        // Jika gagal, kembali ke halaman register dengan pesan error
        $_SESSION['error_message'] = "Terjadi kesalahan. Silakan coba lagi. Error: " . $stmt->error;
        header("Location: register.php");
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    // Jika bukan POST, redirect ke halaman utama
    header("Location: index.php");
    exit();
}
?>