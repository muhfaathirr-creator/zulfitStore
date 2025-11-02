<?php
include 'includes/header.php';

// Cek apakah user sudah login, jika belum, redirect ke login.php
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Anda harus login untuk melanjutkan ke checkout.";
    header('Location: login.php');
    exit;
}

// Cek apakah keranjang kosong
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}
?>

<div class="container">
    <h2 class="section-title text-center mb-5">Proses Checkout</h2>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="checkout-section">
                <h4 class="mb-4"><i class="bi bi-person me-2"></i>Informasi Pengiriman</h4>
                
                <div class="alert alert-info">
                    <p class="mb-0">Informasi pengiriman akan dimasukkan di halaman selanjutnya setelah memilih metode pembayaran.</p>
                </div>
            </div>
            
            <div class="checkout-section mt-4">
                <h4 class="mb-4"><i class="bi bi-credit-card me-2"></i>Metode Pembayaran</h4>
                
                <div class="alert alert-light">
                    <p class="mb-0">Silakan pilih metode pembayaran yang Anda inginkan. Anda akan diarahkan ke halaman detail pembayaran setelah memilih.</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="checkout-section">
                <h4 class="mb-4"><i class="bi bi-receipt me-2"></i>Rangkuman Pesanan</h4>
                
                <?php
                $grand_total = 0;
                foreach ($_SESSION['cart'] as $id => $item):
                    $subtotal = $item['price'] * $item['quantity'];
                    $grand_total += $subtotal;
                ?>
                <div class="d-flex align-items-center mb-3">
                    <img src="asset/img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="me-3 rounded" style="max-height: 60px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                    </div>
                    <div class="text-end">
                        <small>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></small>
                        <div class="fw-bold">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <hr class="my-3">
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Pengiriman</span>
                    <span>Gratis</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span>Pajak</span>
                    <span>Rp <?php echo number_format($grand_total * 0.1, 0, ',', '.'); ?></span>
                </div>
                
                <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                    <span>Total</span>
                    <span>Rp <?php echo number_format($grand_total + ($grand_total * 0.1), 0, ',', '.'); ?></span>
                </div>
                
                <a href="payment_method.php" class="btn btn-hero w-100">Pilih Metode Pembayaran <i class="bi bi-arrow-right"></i></a>
                
                <div class="text-center mt-3">
                    <a href="cart.php" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>