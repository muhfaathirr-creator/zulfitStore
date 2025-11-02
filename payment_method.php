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
    <h2 class="section-title text-center mb-5">Pilih Metode Pembayaran</h2>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="checkout-section">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100 payment-method-card" onclick="selectPaymentMethod('cod')">
                            <div class="card-body text-center">
                                <div class="payment-icon mb-3">
                                    <i class="bi bi-cash fs-1 text-primary"></i>
                                </div>
                                <h5 class="card-title">Cash on Delivery</h5>
                                <p class="card-text">Bayar saat barang diterima</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 payment-method-card" onclick="selectPaymentMethod('transfer')">
                            <div class="card-body text-center">
                                <div class="payment-icon mb-3">
                                    <i class="bi bi-bank fs-1 text-success"></i>
                                </div>
                                <h5 class="card-title">Transfer Bank</h5>
                                <p class="card-text">Lakukan pembayaran melalui transfer bank</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 payment-method-card" onclick="selectPaymentMethod('credit')">
                            <div class="card-body text-center">
                                <div class="payment-icon mb-3">
                                    <i class="bi bi-credit-card fs-1 text-info"></i>
                                </div>
                                <h5 class="card-title">Kartu Kredit</h5>
                                <p class="card-text">Pembayaran dengan kartu kredit/debit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 payment-method-card" onclick="selectPaymentMethod('ewallet')">
                            <div class="card-body text-center">
                                <div class="payment-icon mb-3">
                                    <i class="bi bi-wallet2 fs-1 text-warning"></i>
                                </div>
                                <h5 class="card-title">E-Wallet</h5>
                                <p class="card-text">Pembayaran melalui dompet digital</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="checkout.php" class="btn btn-outline-secondary me-3"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
                    <button type="button" class="btn btn-hero" id="continueBtn" onclick="continueToPayment()" disabled>Continue to Payment <i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let selectedMethod = null;

// Fungsi untuk memilih metode pembayaran
function selectPaymentMethod(method) {
    // Hapus kelas aktif dari semua card
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('selected');
        card.style.borderColor = '';
        card.style.transform = '';
    });
    
    // Tambahkan kelas aktif ke card yang dipilih
    const selectedCard = event.currentTarget;
    selectedCard.classList.add('selected');
    selectedCard.style.borderColor = '#d7385e';
    selectedCard.style.borderWidth = '2px';
    selectedCard.style.transform = 'translateY(-5px)';
    
    // Simpan metode yang dipilih
    selectedMethod = method;
    
    // Aktifkan tombol lanjut
    document.getElementById('continueBtn').disabled = false;
}

// Fungsi untuk melanjutkan ke halaman pembayaran
function continueToPayment() {
    if (selectedMethod) {
        // Redirect ke halaman detail pembayaran sesuai metode yang dipilih
        window.location.href = `payment_detail.php?method=${selectedMethod}`;
    }
}

// Tambahkan style untuk card yang dipilih
const style = document.createElement('style');
style.innerHTML = `
    .payment-method-card {
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    .payment-method-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }
    .payment-method-card.selected {
        border-color: #d7385e;
        border-width: 2px;
        box-shadow: 0 6px 15px rgba(215, 56, 94, 0.3);
    }
`;
document.head.appendChild(style);
</script>

<?php include 'includes/footer.php'; ?>