<?php
require_once 'auth.php';
require_once '../includes/db.php';

$is_edit_mode = false;
$product_id = null;
$product = [
    'name' => '',
    'description' => '',
    'price' => '',
    'stock' => '',
    'image' => ''
];

if (isset($_GET['id'])) {
    $is_edit_mode = true;
    $product_id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $product = $result->fetch_assoc();
    } else {
        // ID tidak ditemukan, mungkin lebih baik redirect atau tampilkan error
        die("Produk tidak ditemukan.");
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_edit_mode ? 'Edit' : 'Tambah'; ?> Produk - Boomy Bouquet</title>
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
                        <a class="nav-link active" href="products.php">Kelola Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">Kelola Pesanan</a>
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
        <h1 style="color: var(--primary-color);"><?php echo $is_edit_mode ? 'Edit' : 'Tambah'; ?> Produk</h1>

        <div class="card product-card">
            <div class="card-body">
                <form action="product_process.php" method="POST">
                    <?php if ($is_edit_mode): ?>
                        <input type="hidden" name="id" value="<?php echo $product_id; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Nama File Gambar (e.g., cake.jpg)</label>
                        <input type="text" class="form-control" id="image" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" required>
                        <div class="form-text">Pastikan gambar sudah ada di folder `asset/img/`.</div>
                    </div>

                    <a href="products.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-hero">Simpan Produk</button>
                </form>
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
