<?php
    // Konfigurasi Database
    $db_host = 'localhost';
    $db_user = 'root'; // User default XAMPP
    $db_pass = '';     // Password default XAMPP
    $db_name = 'tokoonline';

    // Membuat koneksi menggunakan mysqli
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi ke database gagal: " . $conn->connect_error);
    }

    // Set charset
    $conn->set_charset("utf8mb4");

    // Mulai session untuk keranjang belanja dan login
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    ?>