<?php
require_once 'auth.php';
require_once __DIR__ . '/../includes/config.php';

// Handle Create and Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari form
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];
    $id = $_POST['id'] ?? null;

    // Validasi sederhana
    if (empty($name) || empty($price) || !isset($stock) || empty($image)) {
        $_SESSION['error_message'] = "Semua field wajib diisi.";
        header('Location: product_form.php' . ($id ? '?id=' . $id : ''));
        exit;
    }

    if ($id) {
        // --- UPDATE ---
        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdisi", $name, $description, $price, $stock, $image, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Produk berhasil diperbarui.";
        }
        $stmt->close();

    } else {
        // --- CREATE ---
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $stock, $image);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Produk baru berhasil ditambahkan.";
        }
        $stmt->close();
    }

    $conn->close();
    header('Location: products.php');
    exit;
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Produk berhasil dihapus.";
    }

    $stmt->close();
    $conn->close();
    header('Location: products.php');
    exit;
}

// Jika tidak ada aksi yang cocik, redirect
header('Location: products.php');
exit;
?>