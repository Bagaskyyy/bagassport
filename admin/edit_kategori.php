<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM categories WHERE id_kategori = ?");
$query->execute([$id]);
$k = $query->fetch(PDO::FETCH_ASSOC);

if (!$k) { header("Location: kategori.php"); exit(); }

if (isset($_POST['update'])) {
    $nama = $_POST['nama_kategori'];
    
    $sql = "UPDATE categories SET nama_kategori = ? WHERE id_kategori = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$nama, $id])) {
        // --- INI REVISI NOTIFIKASI YANG KAMU MINTA ---
        echo "<script>
                alert('Data berhasil di-update!'); 
                window.location='kategori.php';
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
    <title>Edit Kategori | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8fbff 0%, #fff9f0 100%); min-height: 100vh; display: flex; align-items: center; }
        .card-form { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(255,193,7,0.1); width: 100%; max-width: 400px; margin: auto; background: white; padding: 40px; position: relative; }
        .btn-close-custom { position: absolute; top: 20px; right: 20px; color: #ccc; font-size: 1.2rem; transition: 0.3s; text-decoration: none; }
        .btn-close-custom:hover { color: #ff4757; transform: rotate(90deg); }
    </style>
</head>
<body>
    <div class="card-form shadow">
        <a href="kategori.php" class="btn-close-custom"><i class="fa-solid fa-xmark"></i></a>
        <h4 class="fw-bold mb-4 text-warning text-center">Edit Kategori</h4>
        
        <form method="POST">
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control rounded-3" value="<?= htmlspecialchars($k['nama_kategori']); ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-warning w-100 fw-bold rounded-3 py-2 text-white shadow-sm">Update Kategori</button>
        </form>
    </div>
</body>
</html>