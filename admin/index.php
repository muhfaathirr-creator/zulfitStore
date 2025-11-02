<?php
require_once 'auth.php'; // Panggil script otentikasi
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Boomy Bouquet</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Modern Style CSS -->
    <link rel="stylesheet" href="../asset/css/modern-style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><i class="bi bi-cupcake me-2"></i>Boomy Bouquet - Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php"><i class="bi bi-box-seam me-1"></i>Kelola Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php"><i class="bi bi-cart-check me-1"></i>Kelola Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php"><i class="bi bi-shop me-1"></i>Lihat Toko</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4 text-center"><i class="bi bi-person-badge me-3"></i>Admin Dashboard</h1>
        <h2 class="section-title mb-5">Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
        
        <p class="text-center mb-5">Ini adalah halaman administrasi untuk mengelola toko online Anda.</p>
        
        <div class="row">
            <div class="col-md-6 mb-4 fade-in-element">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="icon-box mb-4">
                            <div class="d-flex justify-content-center align-items-center bg-primary bg-opacity-10 rounded-circle mx-auto" style="width: 80px; height: 80px;">
                                <i class="bi bi-box-seam text-primary fs-1"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Kelola Produk</h5>
                        <p class="card-text">Tambah, ubah, hapus, dan lihat semua produk yang ada di toko Anda.</p>
                        <a href="products.php" class="btn btn-hero">Kelola Produk <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in-element delay-1">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="icon-box mb-4">
                            <div class="d-flex justify-content-center align-items-center bg-success bg-opacity-10 rounded-circle mx-auto" style="width: 80px; height: 80px;">
                                <i class="bi bi-cart-check text-success fs-1"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Kelola Pesanan</h5>
                        <p class="card-text">Lihat pesanan yang masuk dari pelanggan dan kelola statusnya.</p>
                        <a href="orders.php" class="btn btn-hero">Kelola Pesanan <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in-element delay-2">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="icon-box mb-4">
                            <div class="d-flex justify-content-center align-items-center bg-info bg-opacity-10 rounded-circle mx-auto" style="width: 80px; height: 80px;">
                                <i class="bi bi-graph-up text-info fs-1"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Laporan Penjualan</h5>
                        <p class="card-text">Lihat laporan penjualan harian, mingguan, dan bulanan toko Anda.</p>
                        <a href="reports.php" class="btn btn-hero">Lihat Laporan <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 fade-in-element delay-3">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <div class="icon-box mb-4">
                            <div class="d-flex justify-content-center align-items-center bg-warning bg-opacity-10 rounded-circle mx-auto" style="width: 80px; height: 80px;">
                                <i class="bi bi-people text-warning fs-1"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Kelola Pengguna</h5>
                        <p class="card-text">Lihat dan kelola data pelanggan yang terdaftar di toko Anda.</p>
                        <a href="users.php" class="btn btn-hero">Kelola Pengguna <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-custom mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5><i class="bi bi-cupcake me-2"></i>Boomy Bouquet</h5>
                    <p>Buat hari special kamu makin berkesan dengan Boomy Bouquet</p>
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
                    <div class="social-links">
                        <a href="https://www.instagram.com/boomybouquet?igsh=MXJtOWtudnR5dzloaw==" class="btn btn-outline-light btn-sm me-2 rounded-circle"><i class="bi bi-instagram"></i></a>

                    </div>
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