<?php
require_once 'auth.php';
require_once '../includes/db.php'; // Koneksi ke database

// Untuk saat ini, kita hanya menampilkan placeholder
// Kita akan mengimplementasikan fungsi penuh ketika tabel orders sudah dibuat
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Boomy Bouquet</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Modern Style CSS -->
    <link rel="stylesheet" href="../asset/css/modern-style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Boomy Bouquet</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Kelola Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="orders.php">Kelola Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Lihat Toko</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 style="color: var(--primary-color);">Kelola Pesanan</h1>
        <div class="alert alert-info">
            <h4>Fitur Kelola Pesanan</h4>
            <p>Fitur ini akan menampilkan daftar pesanan dari pelanggan, memungkinkan Anda untuk:</p>
            <ul>
                <li>Melihat detail pesanan</li>
                <li>Memperbarui status pesanan (diproses, dikirim, selesai, dll.)</li>
                <li>Mengelola pengiriman</li>
            </ul>
            <p>Untuk saat ini, fitur ini masih dalam pengembangan.</p>
        </div>
        
        <!-- Placeholder untuk tabel pesanan -->
        <div class="card product-card">
            <div class="card-body">
                <h5 class="card-title">Pesanan Terbaru</h5>
                <p>Belum ada pesanan masuk.</p>
            </div>
        </div>
    </div>

    <footer class="footer-custom mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>Boomy Bouquet</h5>
                    <p class="pe-4">Buat hari special kamu makin berkesan dengan Boomy Bouquet</p>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-4 mb-lg-0">
                    <h5>Produk</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Bouquet</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                    <h5>Customer Service</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Cara Pemesanan</a></li>
                        <li><a href="#">Hubungi Kami</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4 mb-lg-0">
                    <h5>Ikuti Kami</h5>
                    <a href="https://www.instagram.com/boomybouquet?igsh=MXJtOWtudnR5dzloaw==" class="btn btn-outline-light btn-sm me-2"><i class="bi bi-instagram"></i></a>

                </div>
            </div>
        </div>
    </footer>
    <div class="footer-bottom">
        © 2025 Boomy Bouquet - All Rights Reserved.
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>