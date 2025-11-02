<?php
include 'includes/header.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Anda harus login untuk melanjutkan ke checkout.";
    header('Location: login.php');
    exit;
}

// Cek apakah form pembayaran telah disubmit
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payment_method.php');
    exit;
}

$payment_method = $_POST['payment_method'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$phone = $_POST['phone'] ?? '';

// Validasi data
if (empty($full_name) || empty($email) || empty($address) || empty($city) || empty($phone)) {
    $_SESSION['error_message'] = "Harap lengkapi semua informasi pengiriman.";
    header('Location: payment_detail.php?method=' . $payment_method);
    exit;
}

// Data pesanan
$order_data = [
    'payment_method' => $payment_method,
    'full_name' => $full_name,
    'email' => $email,
    'address' => $address,
    'city' => $city,
    'phone' => $phone,
    'items' => $_SESSION['cart'],
    'order_date' => date('Y-m-d H:i:s')
];

// Hitung total
$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}
$order_data['total'] = $grand_total + ($grand_total * 0.1); // Termasuk pajak 10%
?>

<div class="container">
    <h2 class="section-title text-center mb-5">Konfirmasi Pesanan</h2>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="checkout-section">
                <div class="text-center mb-4">
                    <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                    <h3 class="mt-3">Pesanan Anda Telah Dibuat</h3>
                    <p class="text-muted">Terima kasih telah berbelanja di Boomy Bouquet</p>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Informasi Pengiriman</h5>
                        <address>
                            <strong><?php echo htmlspecialchars($full_name); ?></strong><br>
                            <?php echo htmlspecialchars($address); ?><br>
                            <?php echo htmlspecialchars($city); ?><br>
                            Email: <?php echo htmlspecialchars($email); ?><br>
                            Telp: <?php echo htmlspecialchars($phone); ?>
                        </address>
                    </div>
                    <div class="col-md-6">
                        <h5>Detail Pesanan</h5>
                        <p><strong>ID Pesanan:</strong> #<?php echo rand(10000, 99999); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo $order_data['order_date']; ?></p>
                        <p><strong>Metode Pembayaran:</strong> 
                            <?php 
                            switch($payment_method) {
                                case 'cod': echo 'Cash on Delivery'; break;
                                case 'transfer': echo 'Transfer Bank'; break;
                                case 'credit': echo 'Kartu Kredit'; break;
                                case 'ewallet': echo 'E-Wallet'; break;
                                default: echo 'Tidak Diketahui';
                            }
                            ?>
                        </p>
                    </div>
                </div>
                
                <h5>Daftar Produk</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            foreach ($_SESSION['cart'] as $id => $item):
                                $subtotal = $item['price'] * $item['quantity'];
                                $grand_total += $subtotal;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>Rp <?php echo number_format($grand_total + ($grand_total * 0.1), 0, ',', '.'); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <?php if($payment_method === 'transfer'): ?>
                <div class="alert alert-warning mt-4">
                    <h5><i class="bi bi-exclamation-triangle me-2"></i>Instruksi Pembayaran</h5>
                    <p>Silakan lakukan pembayaran ke rekening berikut dalam waktu 24 jam:</p>
                    <p><strong>BCA: 1234567890</strong> a.n. Boomy Bouquet</p>
                    <p>Setelah melakukan pembayaran, harap lakukan konfirmasi pembayaran melalui menu konfirmasi pesanan di akun Anda.</p>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-5">
                    <a href="index.php" class="btn btn-hero me-3"><i class="bi bi-shop me-2"></i>Lanjutkan Belanja</a>
                    <a href="my_orders.php" class="btn btn-outline-primary"><i class="bi bi-receipt me-2"></i>Lihat Pesanan Saya</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Kosongkan keranjang setelah pesanan diproses
$_SESSION['cart'] = [];

include 'includes/footer.php'; ?>