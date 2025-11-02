<?php
/**
 * Script untuk mengubah password admin menjadi hash
 * Digunakan untuk mengganti password admin dengan aman
 */

// Fungsi untuk menghasilkan hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Fungsi untuk memperbarui password admin di database
function updateAdminPassword($username, $newPassword, $conn) {
    $hashedPassword = hashPassword($newPassword);
    
    // Prepare statement untuk mencegah SQL injection
    $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashedPassword, $username);
    
    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Password admin berhasil diperbarui.',
            'hashed_password' => $hashedPassword
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Gagal memperbarui password: ' . $conn->error
        ];
    }
    
    $stmt->close();
}

// Fungsi untuk menambahkan admin baru
function createAdmin($username, $newPassword, $conn) {
    $hashedPassword = hashPassword($newPassword);
    
    // Prepare statement untuk mencegah SQL injection
    $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashedPassword);
    
    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Admin baru berhasil dibuat.',
            'hashed_password' => $hashedPassword
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Gagal membuat admin: ' . $conn->error
        ];
    }
    
    $stmt->close();
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Include koneksi database
    require_once '../includes/config.php';
    
    $action = $_POST['action'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $result = [
            'success' => false,
            'message' => 'Username dan password harus diisi.'
        ];
    } else {
        if ($action === 'update') {
            $result = updateAdminPassword($username, $password, $conn);
        } elseif ($action === 'create') {
            $result = createAdmin($username, $password, $conn);
        } else {
            $result = [
                'success' => false,
                'message' => 'Aksi tidak valid.'
            ];
        }
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Password Hash Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center" style="margin-top: 50px;">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Admin Password Hash Generator</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($result)): ?>
                            <div class="alert alert-<?php echo $result['success'] ? 'success' : 'danger'; ?>">
                                <?php echo htmlspecialchars($result['message']); ?>
                                <?php if (isset($result['hashed_password'])): ?>
                                    <br><strong>Hash Password:</strong> <?php echo htmlspecialchars($result['hashed_password']); ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="action" class="form-label">Aksi</label>
                                <select class="form-select" id="action" name="action" required>
                                    <option value="">Pilih Aksi</option>
                                    <option value="update">Update Password Admin yang Ada</option>
                                    <option value="create">Buat Admin Baru</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Proses</button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <h5>Informasi Password Default:</h5>
                        <p>Username: <strong>admin</strong></p>
                        <p>Password: <strong>1234</strong></p>
                        <p>Password Hash: <code>$2y$10$8K1p/a0dURXAm7QiTRqNa.E33N3slj/0Q52m7CbMYbftvE9rBVita</code></p>
                        
                        <h5 class="mt-4">Cara Penggunaan:</h5>
                        <ol>
                            <li>Pilih aksi yang ingin dilakukan (update password yang ada atau buat admin baru)</li>
                            <li>Masukkan username admin</li>
                            <li>Masukkan password baru yang diinginkan</li>
                            <li>Klik tombol "Proses"</li>
                            <li>Password akan disimpan dalam bentuk hash yang aman di database</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>