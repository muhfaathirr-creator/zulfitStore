<?php
/**
 * Script command line untuk mengubah password admin menjadi hash
 * Digunakan untuk mengganti password admin dengan aman dari command line
 */

// Fungsi untuk menghasilkan hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Fungsi untuk memperbarui password admin di database
function updateAdminPassword($username, $newPassword, $conn) {
    $hashedPassword = hashPassword($newPassword);
    
    // Prepare statement untuk mencegah SQL injection
    $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashedPassword, $username);
    
    if ($stmt->execute()) {
        echo "Password admin berhasil diperbarui.\n";
        echo "Username: " . $username . "\n";
        echo "Password baru (hash): " . $hashedPassword . "\n";
        return true;
    } else {
        echo "Gagal memperbarui password: " . $conn->error . "\n";
        return false;
    }
    
    $stmt->close();
}

// Fungsi untuk menambahkan admin baru
function createAdmin($username, $newPassword, $conn) {
    $hashedPassword = hashPassword($newPassword);
    
    // Prepare statement untuk mencegah SQL injection
    $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashedPassword);
    
    if ($stmt->execute()) {
        echo "Admin baru berhasil dibuat.\n";
        echo "Username: " . $username . "\n";
        echo "Password (hash): " . $hashedPassword . "\n";
        return true;
    } else {
        echo "Gagal membuat admin: " . $conn->error . "\n";
        return false;
    }
    
    $stmt->close();
}

// Periksa apakah script dijalankan dari command line
if (php_sapi_name() !== 'cli') {
    die("Script ini hanya bisa dijalankan dari command line.\n");
}

// Periksa apakah parameter cukup
if ($argc < 4) {
    echo "Penggunaan: php admin_password_cli.php <action> <username> <password>\n";
    echo "Action: update (untuk update password admin yang ada) atau create (untuk buat admin baru)\n";
    echo "Contoh: php admin_password_cli.php update admin 1234\n";
    exit(1);
}

$action = $argv[1];
$username = $argv[2];
$password = $argv[3];

// Include koneksi database
require_once '../includes/config.php';

if (empty($username) || empty($password)) {
    echo "Username dan password harus diisi.\n";
    exit(1);
}

if ($action === 'update') {
    updateAdminPassword($username, $password, $conn);
} elseif ($action === 'create') {
    createAdmin($username, $password, $conn);
} else {
    echo "Aksi tidak valid. Gunakan 'update' atau 'create'.\n";
    exit(1);
}

$conn->close();
?>