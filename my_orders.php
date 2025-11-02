<?php
include 'includes/header.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Anda harus login untuk melihat pesanan.";
    header('Location: login.php');
    exit;
}

// Di implementasi sebenarnya, kita akan mengambil data pesanan dari database
// Untuk sekarang, kita buat placeholder
$orders = [
    [
        'id' => '001',
        'date' => '2023-06-15',
        'total' => 150000,
        'status' => 'Diproses',
        'payment_method' => 'Transfer Bank'
    ],
    [
        'id' => '002',
        'date' => '2023-07-22',
        'total' => 320000,
        'status' => 'Dikirim',
        'payment_method' => 'Cash on Delivery'
    ]
];
?>

<div class="container">
    <h2 class="section-title text-center mb-5">Daftar Pesanan Saya</h2>
    
    <?php if (count($orders) > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Metode Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['date']; ?></td>
                    <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="badge 
                            <?php 
                                if($order['status'] === 'Diproses') echo 'bg-warning';
                                elseif($order['status'] === 'Dikirim') echo 'bg-info';
                                elseif($order['status'] === 'Selesai') echo 'bg-success';
                                else echo 'bg-secondary';
                            ?>">
                            <?php echo $order['status']; ?>
                        </span>
                    </td>
                    <td><?php echo $order['payment_method']; ?></td>
                    <td>
                        <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center">
        <div class="alert alert-info">
            <i class="bi bi-inbox fs-1 mb-3 d-block"></i>
            <h5>Belum Ada Pesanan</h5>
            <p>Anda belum memiliki pesanan apapun. Yuk, mulai berbelanja sekarang!</p>
            <a href="index.php" class="btn btn-hero">Mulai Belanja</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>