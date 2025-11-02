<?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6 col-sm-8">
                <div class="card shadow-sm border-0 fade-in-element">
                    <div class="card-header text-center py-4">
                        <h3><i class="bi bi-person-circle me-2"></i>Login Pengguna</h3>
                    </div>
                    <div class="card-body p-5">
                        <?php 
                        if (isset($_SESSION['success_message'])) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['success_message'] . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                            unset($_SESSION['success_message']); // Hapus pesan setelah ditampilkan
                        }
                        if (isset($_SESSION['error_message'])) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error_message'] . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                            unset($_SESSION['error_message']);
                        }
                        ?>
                        <form action="login_process.php" method="POST">
                            <div class="mb-4">
                                <label for="username" class="form-label">Username atau Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-hero">Login <i class="bi bi-box-arrow-in-right"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        Belum punya akun? <a href="register.php" class="text-decoration-none"><b>Daftar di sini</b></a>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-house-door me-1"></i>Kembali ke Home</a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>