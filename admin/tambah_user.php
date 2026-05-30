<?php
session_start();
require '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil data level untuk dropdown
$levels = $conn->query("SELECT * FROM level_user")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['simpan'])) {
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $id_level     = $_POST['id_level'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $alamat       = trim($_POST['alamat']);
    $no_hp        = trim($_POST['no_hp']);

    // --- LOGIKA VALIDASI BARU ---
    if ($id_level == 3) {
        // Jika level adalah Customer, pastikan data profil tidak kosong
        if (empty($nama_lengkap) || empty($alamat) || empty($no_hp)) {
            echo "<script>alert('Gagal! Untuk level Customer, Nama Lengkap, Alamat, dan No HP wajib diisi.'); window.history.back();</script>";
            exit();
        }
    }
    // ----------------------------

    try {
        $conn->beginTransaction();

        // 1. Masukkan ke tabel user_login
        $query = $conn->prepare("INSERT INTO user_login (username, password, id_level) VALUES (?, ?, ?)");
        $query->execute([$username, $password, $id_level]);

        $id_user_baru = $conn->lastInsertId();

        // 2. Masukkan ke tabel customers
        if ($id_level == 3) {
            $query_cust = $conn->prepare("INSERT INTO customers (id_user, nama_pembeli, alamat, nomor_hp) VALUES (?, ?, ?, ?)");
            $query_cust->execute([$id_user_baru, $nama_lengkap, $alamat, $no_hp]);
        }

        $conn->commit();
        echo "<script>alert('User Berhasil disimpan!'); window.location='user.php';</script>";
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        echo "<script>alert('Gagal menyimpan data: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fbff 0%, #e3f2fd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }

        .card-form {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.1);
            width: 100%;
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px 40px;
            position: relative;
        }

        .btn-close-custom {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #ccc;
            font-size: 1.2rem;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-close-custom:hover {
            color: #ff4757;
            transform: rotate(90deg);
        }

        .btn-save {
            background: #00a8ff;
            color: white;
            border-radius: 12px;
            width: 100%;
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-save:hover {
            background: #007bff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 168, 255, 0.3);
        }

        .form-label {
            font-size: 0.85rem;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }

        .section-title {
            font-size: 0.9rem;
            color: #00a8ff;
            font-weight: 600;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="card-form shadow">
        <a href="user.php" class="btn-close-custom"><i class="fa-solid fa-xmark"></i></a>

        <h4 class="fw-bold mb-4 text-primary text-center">Tambah User & Profil</h4>

        <form method="POST">
            <div class="section-title"><i class="fa-solid fa-lock me-2"></i>Informasi Akun</div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold text-secondary">Level Akses</label>
                    <select name="id_level" class="form-select shadow-sm" required>
                        <option value="" disabled selected>Pilih Level</option>
                        <?php foreach ($levels as $l): ?>
                            <option value="<?= $l['id_level']; ?>"><?= $l['nama_level']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-mb-4">
                    <label class="form-label fw-bold text-secondary">Username</label>
                    <input type="text" name="username" class="form-control shadow-sm" placeholder="Username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control shadow-sm border-end-0" placeholder="Masukkan password" required style="border-radius: 10px 0 0 10px;">
                        <span class="input-group-text bg-white shadow-sm border-start-0" id="togglePassword" style="border-radius: 0 10px 10px 0; cursor: pointer;">
                            <i class="fa-solid fa-eye-slash text-muted"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="section-title mt-2"><i class="fa-solid fa-user me-2"></i>Detail Profil (Untuk Customer)</div>
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control shadow-sm" placeholder="Nama lengkap sesuai identitas">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">No. WhatsApp</label>
                <input type="number" name="no_hp" class="form-control shadow-sm" placeholder="08123xxxx">
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control shadow-sm" rows="2" placeholder="Alamat pengiriman..."></textarea>
            </div>

            <button type="submit" name="simpan" class="btn-save shadow-sm">Simpan Data User</button>
        </form>
        <script>
            const selectLevel = document.querySelector('select[name="id_level"]');
            const profilSection = document.getElementById('profil-section'); // Tambahkan ID ini di div profilmu

            selectLevel.addEventListener('change', function() {
                if (this.value == "3") {
                    // Beri tanda atau alert kecil jika mau secara visual
                    console.log("Mode Customer Aktif: Data Wajib Diisi");
                }
            });
        </script>
    </div>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function(e) {
            // toggle tipe input
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            // toggle icon
            this.querySelector('i').classList.toggle('fa-eye-slash');

            this.querySelector('i').classList.toggle('fa-eye');
        });
    </script>
</body>

</html>