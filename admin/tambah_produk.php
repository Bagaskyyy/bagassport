<?php
session_start();
require '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil semua daftar kategori untuk dropdown
$kategori = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['simpan'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_barang = $_POST['nama_barang'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    
    // Logika upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];
    $path   = "../assets/img/" . $gambar;

    if (move_uploaded_file($tmp, $path)) {
        // Insert data ke database
        $sql = "INSERT INTO products (id_kategori, nama_barang, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_kategori, $nama_barang, $harga, $stok, $gambar]);

        header("Location: produk.php");
        exit();
    } else {
        echo "<script>alert('Gagal upload gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8fbff 0%, #e3f2fd 100%); min-height: 100vh; display: flex; align-items: center; }
        .card-form { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,123,255,0.1); width: 100%; max-width: 450px; margin: auto; background: white; padding: 40px; position: relative; }
        .btn-close-custom { position: absolute; top: 20px; right: 20px; color: #ccc; font-size: 1.2rem; transition: 0.3s; text-decoration: none; }
        .btn-close-custom:hover { color: #ff4757; transform: rotate(90deg); }
        #preview { width: 80px; height: 80px; object-fit: cover; border-radius: 15px; margin-bottom: 15px; box-shadow: 0 5px 10px rgba(0,0,0,0.1); display: none; margin-left: auto; margin-right: auto; }
    </style>
</head>
<body>
    <div class="card-form shadow">
        <a href="produk.php" class="btn-close-custom"><i class="fa-solid fa-xmark"></i></a>
        <h4 class="fw-bold mb-4 text-primary text-center">Tambah Produk</h4>
        
        <form method="POST" enctype="multipart/form-data">
            
            <div class="text-center">
                <img id="preview" src="#" alt="Preview Gambar">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Kategori</label>
                <select name="id_kategori" class="form-select rounded-3" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach($kategori as $k): ?>
                        <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control rounded-3" placeholder="Masukkan nama produk" required>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label small fw-bold text-secondary">Harga</label>
                    <input type="number" name="harga" class="form-control rounded-3" placeholder="0" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label small fw-bold text-secondary">Stok</label>
                    <input type="number" name="stok" class="form-control rounded-3" placeholder="0" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Foto Produk</label>
                <input type="file" name="gambar" class="form-control rounded-3" id="imgInput" accept="image/*" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary w-100 fw-bold rounded-3 py-2 text-white shadow-sm">Simpan Produk</button>
        </form>
    </div>

    <script>
        // Fitur preview gambar otomatis
        imgInput.onchange = evt => {
            const [file] = imgInput.files
            if (file) {
                preview.src = URL.createObjectURL(file)
                preview.style.display = 'block'
            }
        }
    </script>
</body>
</html>