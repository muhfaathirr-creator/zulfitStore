<?php require_once 'db.php'; ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Boomy Bouquet</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Google Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <!-- Modern Style CSS -->
        <link rel="stylesheet" href="asset/css/modern-style.css">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-custom">
      <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-cupcake"></i> Boomy Bouquet</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="cart.php">Keranjang <i class="bi bi-cart"></i><span id="cart-count" class="badge bg-light text-dark" style="display:none;">0</span></a>
            </li>
            <?php if (isset($_SESSION['user_id'])):
              ?>
              <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout <i class="bi bi-box-arrow-right"></i></a>
              </li>
            <?php else:
              ?>
              <li class="nav-item">
                <a class="nav-link" href="login.php">Login <i class="bi bi-box-arrow-in-right"></i></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="register.php">Daftar <i class="bi bi-person-plus"></i></a>
              </li>
            <?php endif; ?>
             <li class="nav-item">
                <a class="nav-link" href="admin/index.php">Admin <i class="bi bi-person-badge"></i></a>
              </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-4">