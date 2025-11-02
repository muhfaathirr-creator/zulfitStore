# Admin Password Management Tools

## Deskripsi
Tools ini digunakan untuk mengelola password admin dengan cara yang aman menggunakan hash. Ada dua versi tools:
1. Versi web (password_hash_generator.php) - untuk penggunaan melalui browser
2. Versi command line (admin_password_cli.php) - untuk penggunaan melalui command prompt/terminal

## Cara Menggunakan Versi Web

1. Akses file `password_hash_generator.php` melalui browser:
   `http://localhost/tokoonline/admin/password_hash_generator.php`

2. Pilih aksi yang ingin dilakukan:
   - Update Password Admin yang Ada
   - Buat Admin Baru

3. Masukkan username admin

4. Masukkan password baru yang diinginkan

5. Klik tombol "Proses"

6. Password akan disimpan dalam bentuk hash yang aman di database

## Cara Menggunakan Versi Command Line

1. Buka command prompt/terminal

2. Navigasi ke direktori admin:
   ```bash
   cd C:\\xampp\\htdocs\\tokoonline\\admin
   ```

3. Jalankan script dengan perintah:
   ```bash
   php admin_password_cli.php <action> <username> <password>
   ```

4. Contoh penggunaan:
   - Untuk update password admin yang ada:
     ```bash
     php admin_password_cli.php update admin 1234
     ```
     
   - Untuk membuat admin baru:
     ```bash
     php admin_password_cli.php create adminuser password123
     ```

## Informasi Password Default

- Username: admin
- Password: 1234
- Password Hash: $2y$10$8K1p/a0dURXAm7QiTRqNa.E33N3slj/0Q52m7CbMYbftvE9rBVita

## Catatan Keamanan

1. Setelah selesai menggunakan tools ini, sebaiknya hapus file `password_hash_generator.php` dan `admin_password_cli.php` untuk alasan keamanan.

2. Jangan lupa untuk selalu menggunakan password yang kuat untuk admin.

3. Tools ini hanya bisa digunakan oleh orang yang memiliki akses ke server/file sistem.