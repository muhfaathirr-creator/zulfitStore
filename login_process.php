<?php
require 'includes/db.php';

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Ambil data dari form
    $username_or_email = $_POST['username'];
    $password = $_POST['password'];

    // 2. Validasi dasar
    if (empty($username_or_email) || empty($password)) {
        $_SESSION['error_message'] = "Username/Email dan Password wajib diisi.";
        header("Location: login.php");
        exit();
    }

    // 3. Cari user di database berdasarkan username atau email
    $stmt = $conn->prepare("SELECT id, username, full_name, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $result = $stmt->get_result();

    // 4. Cek apakah user ditemukan
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 5. Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Password benar, login berhasil
            
            // 6. Simpan data user ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            
            // Arahkan ke halaman utama
            header("Location: index.php");
            exit();
        } else {
            // Password salah
            $_SESSION['error_message'] = "Username atau Password salah.";
            header("Location: login.php");
            exit();
        }
    } else {
        // User tidak ditemukan
        $_SESSION['error_message'] = "Username atau Password salah.";
        header("Location: login.php");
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