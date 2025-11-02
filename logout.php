<?php
// Mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Hapus semua variabel session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Arahkan kembali ke halaman utama dengan pesan
// Kita mulai session lagi hanya untuk mengirim pesan flash
session_start();
$_SESSION['success_message'] = "Anda telah berhasil logout.";
header("Location: login.php");
exit();
?>