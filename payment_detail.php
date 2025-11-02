<?php
include 'includes/header.php';

// Cek apakah user sudah login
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

// Dapatkan metode pembayaran dari parameter URL
$payment_method = $_GET['method'] ?? '';
$payment_methods = [
    'cod' => 'Cash on Delivery',
    'transfer' => 'Transfer Bank',
    'credit' => 'Kartu Kredit',
    'ewallet' => 'E-Wallet'
];

// Validasi metode pembayaran
if (!array_key_exists($payment_method, $payment_methods)) {
    header('Location: payment_method.php');
    exit;
}

$method_name = $payment_methods[$payment_method];
?>

<div class="container">
    <h2 class="section-title text-center mb-5">Detail Pembayaran - <?php echo $method_name; ?></h2>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="checkout-section">
                <h4 class="mb-4"><i class="bi bi-person me-2"></i>Informasi Pengiriman</h4>
                
                <form id="paymentForm" action="process_payment.php" method="POST">
                    <input type="hidden" name="payment_method" value="<?php echo $payment_method; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fullName" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="fullName" name="full_name" placeholder="Nama lengkap Anda" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="email@contoh.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Alamat lengkap untuk pengiriman" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">Kota</label>
                            <input type="text" class="form-control" id="city" name="city" placeholder="Kota tempat tinggal" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Nomor telepon aktif" required>
                        </div>
                    </div>
                    
                    <!-- Bagian khusus berdasarkan metode pembayaran -->
                    <?php if($payment_method === 'cod'): ?>
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle me-2"></i>Metode Pembayaran Cash on Delivery</h5>
                        <p>Anda akan membayar saat barang diterima. Tim pengiriman kami akan menghubungi Anda sebelum pengiriman.</p>
                    </div>
                    
                    <?php elseif($payment_method === 'transfer'): ?>
                    <div class="payment-instruction">
                        <h5 class="mb-3">Instruksi Pembayaran Transfer Bank</h5>
                        <div class="alert alert-warning">
                            <h6>Rekening Tujuan:</h6>
                            <p class="mb-1">Bank: BCA</p>
                            <p class="mb-1">No. Rekening: 1234567890</p>
                            <p class="mb-0">Atas Nama: Boomy Bouquet</p>
                        </div>
                        <p>Setelah melakukan transfer, mohon lakukan konfirmasi pembayaran melalui halaman konfirmasi yang akan ditampilkan setelah pesanan dibuat.</p>
                    </div>
                    
                    <?php elseif($payment_method === 'credit'): ?>
                    <div class="credit-card-form">
                        <h5 class="mb-3">Detail Kartu Kredit</h5>
                        <div class="mb-3">
                            <label for="cardNumber" class="form-label">Nomor Kartu</label>
                            <input type="text" class="form-control" id="cardNumber" name="card_number" placeholder="1234 5678 9012 3456" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expiryDate" class="form-label">Tanggal Kadaluarsa</label>
                                <input type="text" class="form-control" id="expiryDate" name="expiry_date" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="cardName" class="form-label">Nama pada Kartu</label>
                            <input type="text" class="form-control" id="cardName" name="card_name" placeholder="Nama sesuai kartu" required>
                        </div>
                    </div>
                    
                    <?php elseif($payment_method === 'ewallet'): ?>
                    <div class="ewallet-form">
                        <h5 class="mb-3">Detail E-Wallet</h5>
                        <div class="mb-3">
                            <label for="ewalletNumber" class="form-label">Nomor E-Wallet</label>
                            <input type="text" class="form-control" id="ewalletNumber" name="ewallet_number" placeholder="Nomor telepon atau email akun e-wallet" required>
                        </div>
                        <div class="mb-3">
                            <label for="ewalletType" class="form-label">Jenis E-Wallet</label>
                            <select class="form-select" id="ewalletType" name="ewallet_type" required>
                                <option value="">Pilih Jenis E-Wallet</option>
                                <option value="ovo">OVO</option>
                                <option value="dana">DANA</option>
                                <option value="gopay">GoPay</option>
                                <option value="linkaja">LinkAja</option>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?>
                </form>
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
                
                <button type="submit" form="paymentForm" class="btn btn-hero w-100">Proses Pesanan <i class="bi bi-check2"></i></button>
                
                <div class="text-center mt-3">
                    <a href="payment_method.php" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke Metode Pembayaran</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>