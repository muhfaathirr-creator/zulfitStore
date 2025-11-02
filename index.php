<?php include 'includes/header.php'; ?>

    <div class="text-center my-5 py-4">
        <h1 class="display-4">Manisnya Setiap Momen, Hanya di Boomy Bouquet</h1>
        <p class="lead">Rangkaian cinta yang bisa dilihat</p>
    </div>

    

    <div class="container mt-5">
        <h2 class="section-title fade-in-element">Produk Kami</h2>
        
        <div class="row">
            <?php
            // Data produk sementara, nantinya ini akan diambil dari database
            $products = [
        1 => ['name' => 'Bouquet Maroon Elegan', 'price' => 85000, 'image' => 'Bouquet Maroon.png', 'description' => 'Bouquet elegan dengan warna maroon yang romantis untuk pasangan Anda.'],
        2 => ['name' => 'Bouquet Money Uang', 'price' => 115000, 'image' => 'Bouquet Money Uangu.png', 'description' => 'Bouquet unik dengan uang sebagai bagian dari tampilan yang mewah.'],
        3 => ['name' => 'Bouquet Snack & Bunga', 'price' => 45000, 'image' => 'Bouquet Snack & Bunga.png', 'description' => 'Bouquet yang menggabungkan bunga dan camilan lezat dalam satu paket.'],
        4 => ['name' => 'Bouquet Snack Special', 'price' => 42000, 'image' => 'Bouquet Snack.png', 'description' => 'Bouquet dengan camilan premium untuk momen istimewa.'],
        5 => ['name' => 'Bouquet Wisuda Spesial', 'price' => 65000, 'image' => 'Bouquet wisuda.png', 'description' => 'Bouquet yang indah untuk merayakan kelulusan.'],
        6 => ['name' => 'Bouquet Wisuda & Money Jumbo', 'price' => 110000, 'image' => 'Bouquet Wisuda & Money Jumbo.png', 'description' => 'Bouquet wisuda besar dengan tambahan uang sebagai hadiah istimewa.'],
        7 => ['name' => 'Bouquet Wisuda & Snack', 'price' => 48000, 'image' => 'Bouquet Wisuda & Snack.png', 'description' => 'Bouquet wisuda lengkap dengan snack premium sebagai teman perayaan.'],
        8 => ['name' => 'Bouquet Wisuda Premium', 'price' => 80000, 'image' => 'Bouquet wisuda (2).png', 'description' => 'Bouquet wisuda eksklusif dengan bunga-bunga pilihan.'],
    ];

            foreach ($products as $id => $product):
            ?>
            <div class="col-md-6 col-lg-3 mb-4 fade-in-element">
                <div class="card product-card h-100">
                    <img src="asset/img/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text flex-grow-1"><?php echo $product['description']; ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <h6 class="card-subtitle mb-0">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></h6>
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                        <a href="cart.php?action=add&id=<?php echo $id; ?>" class="btn btn-buy mt-3">Tambah ke Keranjang <i class="bi bi-cart-plus"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>