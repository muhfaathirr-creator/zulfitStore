// Fungsi untuk menghitung jumlah item di keranjang
function updateCartCount() {
    // Di implementasi nyata, fungsi ini akan menghitung jumlah item di keranjang
    // Untuk sekarang, kita hanya menampilkan animasi jika keranjang kosong atau tidak
    
    // Contoh: dapatkan jumlah item dari session atau dari DOM
    const cartItems = document.querySelectorAll('.cart-item').length;
    const cartCountElement = document.getElementById('cart-count');
    
    if (cartCountElement) {
        if(cartItems > 0) {
            cartCountElement.textContent = cartItems;
            cartCountElement.style.display = 'inline';
        } else {
            cartCountElement.style.display = 'none';
        }
    }
}

// Fungsi untuk menambahkan efek animasi pada elemen yang muncul
function animateOnScroll() {
    const elements = document.querySelectorAll('.fade-in-element');
    
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('show');
        }
    });
}

// Event listener untuk scroll
window.addEventListener('scroll', animateOnScroll);

// Panggil fungsi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    animateOnScroll(); // Untuk elemen yang sudah terlihat saat halaman dimuat
    
    // Tambahkan efek hover pada produk
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Tambahkan animasi untuk tombol
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});

// Fungsi untuk mengelola jumlah produk di keranjang
function updateQuantity(button, change) {
    const input = button.parentElement.querySelector('input[type="number"]');
    let value = parseInt(input.value);
    
    if (isNaN(value)) value = 1;
    
    value += change;
    
    if (value < 1) value = 1;
    
    input.value = value;
    
    // Update keranjang secara real-time jika diperlukan
    updateCartTotal();
}

// Fungsi untuk mengupdate total belanja
function updateCartTotal() {
    // Di implementasi nyata, fungsi ini akan menghitung total harga
    // berdasarkan jumlah dan harga produk
    console.log("Cart total updated");
}