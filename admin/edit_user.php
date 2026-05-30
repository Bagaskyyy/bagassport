<?php
session_start();
require '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_GET['id'];

// 1. Ambil data user_login join dengan customers (jika ada)
$query = $conn->prepare("SELECT u.*, c.nama_pembeli, c.alamat, c.nomor_hp 
                         FROM user_login u 
                         LEFT JOIN customers c ON u.id_user = c.id_user 
                         WHERE u.id_user = ?");
$query->execute([$id_user]);
$u = $query->fetch(PDO::FETCH_ASSOC);

if (!$u) { header("Location: user.php"); exit(); }

// Ambil data level untuk dropdown
$levels = $conn->query("SELECT * FROM level_user")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {
    $username     = $_POST['username'];
    $id_level     = $_POST['id_level'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $alamat       = trim($_POST['alamat']);
    $no_hp        = trim($_POST['no_hp']);
    
    // Logika Password: Jika diisi maka update, jika kosong pakai yang lama
    if (!empty($_POST['password'])) {
        $password = $_POST['password']; // Disarankan password_hash($_POST['password'], PASSWORD_DEFAULT)
    } else {
        $password = $u['password'];
    }

    // Validasi khusus level Customer (3)
    if ($id_level == 3 && (empty($nama_lengkap) || empty($alamat) || empty($no_hp))) {
        echo "<script>alert('Gagal! Data profil Customer wajib lengkap.'); window.history.back();</script>";
        exit();
    }

    try {
        $conn->beginTransaction();

        // 1. Update user_login
        $up_user = $conn->prepare("UPDATE user_login SET username=?, password=?, id_level=? WHERE id_user=?");
        $up_user->execute([$username, $password, $id_level, $id_user]);

        // 2. Kelola data customers
        if ($id_level == 3) {
            // Cek apakah data di tabel customers sudah ada sebelumnya?
            $check_cust = $conn->prepare("SELECT id_user FROM customers WHERE id_user = ?");
            $check_cust->execute([$id_user]);
            
            if ($check_cust->rowCount() > 0) {
                // Update jika sudah ada
                $up_cust = $conn->prepare("UPDATE customers SET nama_pembeli=?, alamat=?, nomor_hp=? WHERE id_user=?");
                $up_cust->execute([$nama_lengkap, $alamat, $no_hp, $id_user]);
            } else {
                // Insert jika ternyata belum ada (misal sebelumnya user level 1 pindah ke 3)
                $ins_cust = $conn->prepare("INSERT INTO customers (id_user, nama_pembeli, alamat, nomor_hp) VALUES (?, ?, ?, ?)");
                $ins_cust->execute([$id_user, $nama_lengkap, $alamat, $no_hp]);
            }
        } else {
            // Jika pindah dari level 3 ke level lain, hapus data di tabel customers (opsional)
            $del_cust = $conn->prepare("DELETE FROM customers WHERE id_user = ?");
            $del_cust->execute([$id_user]);
        }

        $conn->commit();
        echo "<script>alert('User berhasil diupdate!'); window.location='user.php';</script>";
        exit();

    } catch (Exception $e) {
        $conn->rollBack();
        echo "<script>alert('Gagal update: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8fbff 0%, #fff9c4 100%); min-height: 100vh; display: flex; align-items: center; padding: 20px 0; }
        .card-form { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(255,193,7,0.1); width: 100%; max-width: 500px; margin: auto; background: white; padding: 30px 40px; position: relative; }
        .btn-close-custom { position: absolute; top: 20px; right: 20px; color: #ccc; font-size: 1.2rem; transition: 0.3s; text-decoration: none; }
        .btn-close-custom:hover { color: #ff4757; transform: rotate(90deg); }
        .btn-update { background: #ffc107; color: #ffffff; border-radius: 12px; width: 100%; border: none; padding: 12px; font-weight: 600; transition: 0.3s; margin-top: 10px; }
        .btn-update:hover { background: #ffca28; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,193,7,0.3); }
        .section-title { font-size: 0.9rem; color: #ffa000; font-weight: 600; border-bottom: 1px solid #f0f0f0; padding-bottom: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="card-form shadow">
        <a href="user.php" class="btn-close-custom"><i class="fa-solid fa-xmark"></i></a>
        <h4 class="fw-bold mb-4 text-warning text-center">Edit User & Profil</h4>
        
        <form method="POST">
            <div class="section-title"><i class="fa-solid fa-lock me-2"></i>Informasi Akun</div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label small fw-bold text-secondary">Level Akses</label>
                    <select name="id_level" class="form-select rounded-3 shadow-sm" required>
                        <?php foreach($levels as $l): ?>
                            <option value="<?= $l['id_level']; ?>" <?= ($l['id_level'] == $u['id_level']) ? 'selected' : ''; ?>>
                                <?= $l['nama_level']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-mb-4">
                    <label class="form-label small fw-bold text-secondary">Username</label>
                    <input type="text" name="username" class="form-control rounded-3 shadow-sm" value="<?= $u['username']; ?>" required>
                </div>
                <div class="col-mb-4 mb-4">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control border-end-0 shadow-sm" placeholder="Kosongkan jika tetap">
                        <span class="input-group-text bg-white border-start-0 shadow-sm" id="togglePassword" style="cursor: pointer;">
                            <i class="fa-solid fa-eye-slash text-muted"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="section-title mt-2"><i class="fa-solid fa-user me-2"></i>Detail Profil (Khusus Customer)</div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control rounded-3 shadow-sm" value="<?= $u['nama_pembeli'] ?? ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">No. WhatsApp</label>
                <input type="number" name="no_hp" class="form-control rounded-3 shadow-sm" value="<?= $u['nomor_hp'] ?? ''; ?>">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control rounded-3 shadow-sm" rows="2"><?= $u['alamat'] ?? ''; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn-update shadow-sm">Simpan Perubahan</button>
        </form>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>