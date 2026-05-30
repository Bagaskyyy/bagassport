<?php
session_start();
require '../config/koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Sebaiknya nanti pakai password_hash
    $nama_pembeli = $_POST['nama_pembeli'];
    $alamat = $_POST['alamat'];
    $nomor_hp = $_POST['nomor_hp'];
    $id_level = 3; // Otomatis Pembeli

    // Cek apakah username sudah ada
    $cek = $conn->prepare("SELECT * FROM user_login WHERE username = ?");
    $cek->execute([$username]);

    if ($cek->rowCount() > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        try {
            $conn->beginTransaction(); // Mulai transaksi agar data sinkron

            // 1. Simpan ke tabel user_login
            $query_user = $conn->prepare("INSERT INTO user_login (id_level, username, password) VALUES (?, ?, ?)");
            $query_user->execute([$id_level, $username, $password]);
            
            // 2. Ambil ID user yang baru saja dibuat
            $id_user_baru = $conn->lastInsertId();

            // 3. Simpan ke tabel customers (Sesuai image_cccf79.png)
            $query_cust = $conn->prepare("INSERT INTO customers (id_user, nama_pembeli, alamat, nomor_hp) VALUES (?, ?, ?, ?)");
            $query_cust->execute([$id_user_baru, $nama_pembeli, $alamat, $nomor_hp]);

            $conn->commit(); // Simpan permanen jika semua sukses

            $success = "Registrasi Berhasil! Mengalihkan ke halaman login...";
            header("refresh:2; url=login.php");
        } catch (Exception $e) {
            $conn->rollBack(); // Batalkan jika ada error
            $error = "Gagal mendaftar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary-blue: #00a8ff; --dark-blue: #007bff; --soft-blue: #e3f2fd; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8fbff 0%, var(--soft-blue) 100%); min-height: 100vh; display: flex; align-items: center; padding: 40px 0; }
        .register-card { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0, 123, 255, 0.1) !important; padding: 40px; background: white; position: relative; }
        .icon-box { width: 60px; height: 60px; background-color: var(--soft-blue); color: var(--primary-blue); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.8rem; }
        .btn-custom { background-color: var(--primary-blue); color: white; border-radius: 12px; padding: 12px; font-weight: 600; transition: 0.3s; border: none; width: 100%; }
        .btn-custom:hover { background-color: var(--dark-blue); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 168, 255, 0.3); }
        .form-label { font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card register-card">
                    <div class="text-center mb-4">
                        <div class="icon-box"><i class="fa-solid fa-user-plus"></i></div>
                        <h3 class="fw-bold text-dark">Daftar Akun</h3>
                        <p class="text-muted small">Lengkapi data untuk mulai belanja di Bagas Sport</p>
                    </div>

                    <?php if (isset($error)) echo "<div class='alert alert-danger border-0 small'>$error</div>"; ?>
                    <?php if (isset($success)) echo "<div class='alert alert-success border-0 small'>$success</div>"; ?>

                    <form method="POST">
                        <div class="row">
                            <!-- Data Login -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary">Username</label>
                                <input type="text" name="username" class="form-control rounded-3" placeholder="Username" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary">Password</label>
                                <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
                            </div>
                            <!-- Data Profil -->
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_pembeli" class="form-control rounded-3" placeholder="Sesuai KTP/Identitas" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold text-secondary">Nomor WhatsApp/HP</label>
                                <input type="text" name="nomor_hp" class="form-control rounded-3" placeholder="Contoh: 0822..." required>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold text-secondary">Alamat Pengiriman</label>
                                <textarea name="alamat" class="form-control rounded-3" rows="2" placeholder="Alamat lengkap untuk pengiriman barang" required></textarea>
                            </div>
                        </div>
                        <button type="submit" name="register" class="btn btn-custom">Daftar Sekarang</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="small text-muted">Sudah punya akun? <a href="login.php" class="fw-bold text-decoration-none">Login Disini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>