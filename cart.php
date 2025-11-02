<?php
include 'includes/header.php'; // Session sudah dimulai di sini

// Data produk sementara
// Di aplikasi nyata, ini akan diambil dari database berdasarkan ID
$products = [
    1 => ['name' => 'Bouquet Maroon Elegan', 'price' => 85000, 'image' => 'Bouquet Maroon.png'],
    2 => ['name' => 'Bouquet Money Uang', 'price' => 115000, 'image' => 'Bouquet Money Uangu.png'],
    3 => ['name' => 'Bouquet Snack & Bunga', 'price' => 45000, 'image' => 'Bouquet Snack & Bunga.png'],
    4 => ['name' => 'Bouquet Snack Special', 'price' => 42000, 'image' => 'Bouquet Snack.png'],
    5 => ['name' => 'Bouquet Wisuda Spesial', 'price' => 65000, 'image' => 'Bouquet wisuda.png'],
    6 => ['name' => 'Bouquet Wisuda & Money Jumbo', 'price' => 110000, 'image' => 'Bouquet Wisuda & Money Jumbo.png'],
    7 => ['name' => 'Bouquet Wisuda & Snack', 'price' => 48000, 'image' => 'Bouquet Wisuda & Snack.png'],
    8 => ['name' => 'Bouquet Wisuda Premium', 'price' => 80000, 'image' => 'Bouquet wisuda (2).png'],
];

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Logika untuk memproses aksi (tambah, hapus, update, clear)
$action = $_GET['action'] ?? ''; // PHP 7+ null coalesce operator
$id = $_GET['id'] ?? 0;

switch ($action) {
    case 'add':
        if (isset($products[$id])) {
            if (isset($_SESSION['cart'][$id])) {
                // Jika produk sudah ada, tambah jumlahnya
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                // Jika belum ada, tambahkan ke keranjang
                $_SESSION['cart'][$id] = [
                    'name' => $products[$id]['name'],
                    'price' => $products[$id]['price'],
                    'image' => $products[$id]['image'],
                    'quantity' => 1
                ];
            }
        }
        // Arahkan ke halaman keranjang untuk melihat hasilnya
        header('Location: cart.php');
        exit;

    case 'remove':
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: cart.php');
        exit;

    case 'clear':
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit;
    
    case 'update':
        // Menerima permintaan baik dari GET maupun POST
        $update_id = $_POST['id'] ?? $_GET['id'] ?? 0;
        $quantity = (int)($_POST['quantity'] ?? $_GET['quantity'] ?? 0);

        if (isset($_SESSION['cart'][$update_id])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$update_id]['quantity'] = $quantity;
            } else {
                // Hapus jika kuantitas 0 atau kurang
                unset($_SESSION['cart'][$update_id]);
            }
        }
        
        // Jika permintaan dari AJAX, kirim JSON response
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Keranjang diperbarui']);
            exit;
        } else {
            header('Location: cart.php');
            exit;
        }
}

?>

<div class="container">
    <h2 class="section-title text-center mb-5">Keranjang Belanja Anda</h2>

    <?php if (empty($_SESSION['cart'])):
    ?>
        <div class="text-center">
            <div class="alert alert-info alert-dismissible fade show d-inline-block" role="alert">
                <i class="bi bi-cart-x fs-1 mb-3 d-block"></i>
                <h5>Keranjang Anda Kosong</h5>
                <p>Yuk, mulai belanja sekarang!</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="mt-4">
                <a href="index.php" class="btn btn-hero"><i class="bi bi-shop me-2"></i>Mulai Belanja</a>
            </div>
        </div>
    <?php else:
    ?>
        <div class="checkout-section">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="border-top-0">Gambar</th>
                            <th class="border-top-0">Produk</th>
                            <th class="border-top-0">Harga</th>
                            <th class="border-top-0">Jumlah</th>
                            <th class="border-top-0">Subtotal</th>
                            <th class="border-top-0">Aksi</th>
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
                            <td>
                                <img src="asset/img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                            </td>
                            <td>
                                <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                            </td>
                            <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <input type="number" value="<?php echo $item['quantity']; ?>" class="form-control quantity-input" min="1" style="width: 80px;" data-id="<?php echo $id; ?>" data-price="<?php echo $item['price']; ?>">
                                </div>
                            </td>
                            <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            <td>
                                <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end border-top-0"><strong>Grand Total</strong></td>
                            <td colspan="2" class="border-top-0"><strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between mt-4 gap-3">
            <a href="index.php" class="btn btn-outline-secondary flex-fill me-2"><i class="bi bi-arrow-left me-2"></i>Lanjutkan Belanja</a>
            <div class="d-flex flex-wrap gap-2">
                <a href="cart.php?action=clear" class="btn btn-outline-warning flex-fill" onclick="return confirm('Yakin ingin mengosongkan keranjang?')"><i class="bi bi-trash me-2"></i>Kosongkan</a>
                <a href="checkout.php" class="btn btn-hero flex-fill"><i class="bi bi-credit-card me-2"></i>Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ambil semua input jumlah produk
    const quantityInputs = document.querySelectorAll('.quantity-input');
    
    quantityInputs.forEach(function(input) {
        // Update subtotal saat halaman dimuat
        updateSubtotal(input);
        
        input.addEventListener('change', function() {
            const productId = this.getAttribute('data-id');
            const price = parseFloat(this.getAttribute('data-price'));
            const quantity = parseInt(this.value);
            
            // Validasi jumlah
            if(quantity < 1) {
                this.value = 1;
                updateSubtotal(this);
                return;
            }
            
            // Update subtotal untuk produk ini
            updateSubtotal(this);
            
            // Update grand total
            updateGrandTotal();
            
            // Kirim permintaan AJAX untuk update sesi
            updateCartViaAjax(productId, quantity);
        });
    });
    
    function updateSubtotal(element) {
        const price = parseFloat(element.getAttribute('data-price'));
        const quantity = parseInt(element.value);
        const subtotal = price * quantity;
        
        // Update subtotal untuk produk ini
        const row = element.closest('tr');
        const subtotalCell = row.querySelector('td:nth-child(5)'); // Kolom subtotal
        subtotalCell.textContent = 'Rp ' + subtotal.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).replace(/\./g, ',');
    }
    
    function updateGrandTotal() {
        let grandTotal = 0;
        
        // Ambil semua subtotal dan jumlahkan
        document.querySelectorAll('tbody tr').forEach(function(row) {
            const subtotalText = row.querySelector('td:nth-child(5)').textContent;
            const subtotal = parseFloat(subtotalText.replace(/[^\d,]/g, '').replace(/,/g, ''));
            if(!isNaN(subtotal)) {
                grandTotal += subtotal;
            }
        });
        
        // Update grand total di footer
        const grandTotalCell = document.querySelector('tfoot tr td:last-child');
        grandTotalCell.innerHTML = '<strong>Rp ' + grandTotal.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).replace(/\./g, ',') + '</strong>';
    }
    
    function updateCartViaAjax(productId, quantity) {
        // Kirim permintaan AJAX untuk update sesi
        fetch(`cart.php?action=update&id=${productId}&quantity=${quantity}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `id=${productId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                console.log('Keranjang berhasil diperbarui');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>