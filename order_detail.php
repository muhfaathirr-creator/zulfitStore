<?php
include 'includes/header.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Anda harus login untuk melihat detail pesanan.";
    header('Location: login.php');
    exit;
}

// Ambil ID pesanan dari URL
$order_id = $_GET['id'] ?? '';

// Di implementasi sebenarnya, kita akan mengambil data dari database berdasarkan ID
// Untuk sekarang, kita buat data dummy
$order = [
    'id' => '001',
    'date' => '2023-06-15',
    'status' => 'Diproses',
    'payment_method' => 'Transfer Bank',
    'customer_name' => $_SESSION['user_name'] ?? 'Pelanggan',
    'email' => $_SESSION['user_email'] ?? 'email@example.com',
    'address' => 'Jl. Contoh Alamat No. 123, Kota',
    'phone' => '+62 123 4567 890',
    'items' => [
        [
            'name' => 'Bouquet Maroon Elegan',
            'price' => 85000,
            'quantity' => 1,
            'image' => 'Bouquet Maroon.png'
        ],
        [
            'name' => 'Bouquet Money Uang',
            'price' => 115000,
            'quantity' => 1,
            'image' => 'Bouquet Money Uangu.png'
        ]
    ],
    'subtotal' => 200000,
    'shipping' => 0,
    'tax' => 20000,
    'total' => 220000
];
?>

<div class="container">
    <h2 class="section-title text-center mb-5">Detail Pesanan #<?php echo $order['id']; ?></h2>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="checkout-section mb-4">
                <h4 class="mb-4"><i class="bi bi-receipt me-2"></i>Daftar Produk</h4>
                
                <?php foreach ($order['items'] as $item): ?>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <img src="asset/img/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="me-3 rounded" style="max-height: 80px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                    </div>
                    <div class="text-end">
                        <div>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                        <div class="fw-bold">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="checkout-section">
                <h4 class="mb-4"><i class="bi bi-person me-2"></i>Informasi Pengiriman</h4>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Nama Pemesan</h6>
                        <p><?php echo $order['customer_name']; ?></p>
                        
                        <h6>Email</h6>
                        <p><?php echo $order['email']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Nomor Telepon</h6>
                        <p><?php echo $order['phone']; ?></p>
                        
                        <h6>Alamat</h6>
                        <p><?php echo $order['address']; ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="checkout-section">
                <h4 class="mb-4"><i class="bi bi-info-circle me-2"></i>Ringkasan Pesanan</h4>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>ID Pesanan:</span>
                    <span>#<?php echo $order['id']; ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tanggal:</span>
                    <span><?php echo $order['date']; ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Status:</span>
                    <span>
                        <span class="badge 
                            <?php 
                                if($order['status'] === 'Diproses') echo 'bg-warning';
                                elseif($order['status'] === 'Dikirim') echo 'bg-info';
                                elseif($order['status'] === 'Selesai') echo 'bg-success';
                                else echo 'bg-secondary';
                            ?>">
                            <?php echo $order['status']; ?>
                        </span>
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Metode Pembayaran:</span>
                    <span><?php echo $order['payment_method']; ?></span>
                </div>
                
                <hr class="my-3">
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span>Rp <?php echo number_format($order['subtotal'], 0, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Pengiriman</span>
                    <span>Rp <?php echo number_format($order['shipping'], 0, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span>Pajak</span>
                    <span>Rp <?php echo number_format($order['tax'], 0, ',', '.'); ?></span>
                </div>
                
                <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                    <span>Total</span>
                    <span>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></span>
                </div>
                
                <?php if($order['status'] !== 'Selesai'): ?>
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle me-2"></i>Status Pesanan</h6>
                    <p class="mb-0">Pesanan Anda sedang dalam proses. Silakan hubungi kami jika Anda memiliki pertanyaan.</p>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-4">
                    <a href="my_orders.php" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Pesanan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>