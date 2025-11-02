<?php
session_start();
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    echo "Input username: " . $username . "\n";
    echo "Input password: " . $password . "\n";

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo "Jumlah baris yang ditemukan: " . $result->num_rows . "\n";

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        echo "Username dari database: " . $admin['username'] . "\n";
        echo "Password hash dari database: " . $admin['password'] . "\n";
        
        // Verify password
        if (password_verify($password, $admin['password'])) {
            echo "Password cocok!\n";
            echo "Login berhasil\n";
        } else {
            echo "Password tidak cocok!\n";
        }
    } else {
        echo "Username tidak ditemukan!\n";
    }
    
    $stmt->close();
} else {
    echo "Bukan request POST\n";
}
$conn->close();
?>