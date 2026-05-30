<?php
session_start();
require '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
// Ambil data produk yang mau diedit
$query = $conn->prepare("SELECT * FROM products WHERE id_produk = ?");
$query->execute([$id]);
$p = $query->fetch(PDO::FETCH_ASSOC);

// Jika ID tidak ditemukan, tendang balik
if (!$p) { header("Location: produk.php"); exit(); }

// Ambil semua daftar kategori untuk dropdown
$kategori = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar_lama = $_POST['gambar_lama'];
    $gambar_baru = $_FILES['gambar']['name'];
    
    // Logika ganti gambar
    $foto = ($gambar_baru != "") ? $gambar_baru : $gambar_lama;
    if ($gambar_baru != "") {
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/" . $gambar_baru);
    }

    // Update data ke database
    $sql = "UPDATE products SET id_kategori=?, nama_barang=?, harga=?, stok=?, gambar=? WHERE id_produk=?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$id_kategori, $nama_barang, $harga, $stok, $foto, $id])) {
        // --- INI REVISI NOTIFIKASI YANG KAMU MINTA ---
        echo "<script>
                alert('Data berhasil di-update!'); 
                window.location='produk.php';
              </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8fbff 0%, #e3f2fd 100%); min-height: 100vh; display: flex; align-items: center; }
        .card-form { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,123,255,0.1); width: 100%; max-width: 450px; margin: auto; background: white; padding: 40px; position: relative; }
        .btn-close-custom { position: absolute; top: 20px; right: 20px; color: #ccc; font-size: 1.2rem; transition: 0.3s; text-decoration: none; }
        .btn-close-custom:hover { color: #ff4757; transform: rotate(90deg); }
        .img-preview { width: 80px; height: 80px; object-fit: cover; border-radius: 15px; margin-bottom: 15px; box-shadow: 0 5px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="card-form shadow">
        <a href="produk.php" class="btn-close-custom"><i class="fa-solid fa-xmark"></i></a>
        <h4 class="fw-bold mb-4 text-warning text-center">Edit Produk</h4>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?= $p['gambar']; ?>">
            
            <div class="text-center">
                <img src="../assets/img/<?= $p['gambar']; ?>" class="img-preview" onerror="this.src='https://via.placeholder.com/80'">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Kategori</label>
                <select name="id_kategori" class="form-select rounded-3" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach($kategori as $k): ?>
                        <!-- LOGIKA BARU: Jika id_kategori produk sama dengan id_kategori di loop, maka berikan atribut 'selected' -->
                        <option value="<?= $k['id_kategori']; ?>" <?= ($k['id_kategori'] == $p['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $k['nama_kategori']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control rounded-3" value="<?= htmlspecialchars($p['nama_barang']); ?>" required>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label small fw-bold text-secondary">Harga</label>
                    <input type="number" name="harga" class="form-control rounded-3" value="<?= $p['harga']; ?>" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label small fw-bold text-secondary">Stok</label>
                    <input type="number" name="stok" class="form-control rounded-3" value="<?= $p['stok']; ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" class="form-control rounded-3">
            </div>

            <button type="submit" name="update" class="btn btn-warning w-100 fw-bold rounded-3 py-2 text-white shadow-sm">Update Produk</button>
        </form>
    </div>
</body>
</html>