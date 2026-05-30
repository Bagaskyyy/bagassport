<?php
session_start();
require '../config/koneksi.php';

// Proteksi Customer: Khusus Level 3
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil semua kategori untuk menu filter
$categories = $conn->query("SELECT * FROM categories ORDER BY nama_kategori ASC")->fetchAll(PDO::FETCH_ASSOC);

// Logika Filter Kategori
$id_filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';

if ($id_filter) {
    $query_sql = "SELECT p.*, k.nama_kategori 
                  FROM products p 
                  LEFT JOIN categories k ON p.id_kategori = k.id_kategori 
                  WHERE p.stok > 0 AND p.id_kategori = ? 
                  ORDER BY p.id_produk DESC";
    $stmt = $conn->prepare($query_sql);
    $stmt->execute([$id_filter]);
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $produk = $conn->query("SELECT p.*, k.nama_kategori 
                            FROM products p 
                            LEFT JOIN categories k ON p.id_kategori = k.id_kategori 
                            WHERE p.stok > 0 
                            ORDER BY p.id_produk DESC")->fetchAll(PDO::FETCH_ASSOC);
}

$jml_keranjang = isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-blue: #00a8ff;
            --dark-blue: #007bff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fbff;
        }

        .navbar-custom {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
        }

        /* Filter Styling */
        .filter-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .btn-filter {
            border: 2px solid #eef2f7;
            background: white;
            color: #636e72;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-filter:hover,
        .btn-filter.active {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }

        .footer {
            background-color: white;
            padding-top: 50px;
            padding-bottom: 30px;
            text-align: center;
            border-top: 1px solid #eee;
            margin-top: 80px;
            color: #888;
            
        }

        /* Card Styling */
        .card-product {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            background: white;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
            cursor: pointer;
        }

        .card-product:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 168, 255, 0.1);
        }

        .img-wrapper {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .img-product {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-cart {
            background: var(--primary-blue);
            color: white;
            border-radius: 12px;
            border: none;
            padding: 10px;
            font-weight: 600;
            width: 100%;
        }

        .modal-content {
            border-radius: 25px;
            border: none;
        }

        .img-detail {
            width: 100%;
            border-radius: 20px;
            object-fit: cover;
        }

        @media screen and (max-width: 576px) {

            .footer {
                font-size: 15px;
                
            }

        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="dashboard.php"><i class="fa-solid fa-futbol me-2"></i>BagasSport</a>
            <div class="d-flex align-items-center order-lg-3">
                <a href="keranjang.php" class="nav-link position-relative me-4 text-dark">
                    <i class="fa-solid fa-cart-shopping fa-lg"></i>
                    <?php if ($jml_keranjang > 0): ?><span class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle" style="font-size: 0.6rem;"><?= $jml_keranjang ?></span><?php endif; ?>
                </a>
                <a href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-5 text-center">
            <!-- Sapaan Selamat Datang Dinamis -->
            <h2 class="fw-bold text-dark">Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p class="text-muted small">Temukan perlengkapan olahraga terbaikmu di Katalog Bagas Sport.</p>
        </div>

        <!-- Filter Kategori -->
        <div class="filter-container">
            <a href="dashboard.php" class="btn-filter <?= $id_filter == '' ? 'active' : '' ?>">Semua</a>
            <?php foreach ($categories as $cat): ?>
                <a href="dashboard.php?kategori=<?= $cat['id_kategori'] ?>" class="btn-filter <?= $id_filter == $cat['id_kategori'] ? 'active' : '' ?>"><?= htmlspecialchars($cat['nama_kategori']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <?php foreach ($produk as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-product p-3" data-bs-toggle="modal" data-bs-target="#detail<?= $p['id_produk'] ?>">
                        <div class="img-wrapper rounded-4 mb-3">
                            <img src="../assets/img/<?= htmlspecialchars($p['gambar']) ?>" class="img-product" onerror="this.src='https://via.placeholder.com/200'">
                        </div>
                        <h6 class="fw-bold text-dark text-truncate mb-1"><?= htmlspecialchars($p['nama_barang']) ?></h6>
                        <p class="text-primary fw-bold mb-3">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                        <button class="btn-cart"><i class="fa-solid fa-eye me-2"></i> Detail</button>
                    </div>
                </div>

                <!-- Modal Detail Produk -->
                <div class="modal fade" id="detail<?= $p['id_produk'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content p-4">
                            <div class="modal-header border-0 p-0 mb-3">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <img src="../assets/img/<?= htmlspecialchars($p['gambar']) ?>" class="img-detail shadow-sm" onerror="this.src='https://via.placeholder.com/400'">
                                </div>
                                <div class="col-md-6 d-flex flex-column justify-content-center">
                                    <span class="badge bg-light text-primary border border-primary-subtle rounded-pill mb-2 w-fit-content" style="width: fit-content;"><?= htmlspecialchars($p['nama_kategori'] ?? 'Produk') ?></span>
                                    <h3 class="fw-bold text-dark"><?= htmlspecialchars($p['nama_barang']) ?></h3>
                                    <h4 class="text-primary fw-bold mb-4">Rp <?= number_format($p['harga'], 0, ',', '.') ?></h4>
                                    <p class="text-muted mb-4 small">Dapatkan produk berkualitas ini hanya di Bagas Sport. Stok tersisa: <strong><?= $p['stok'] ?> unit</strong>.</p>

                                    <form action="tambah_keranjang.php" method="POST">
                                        <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">
                                        <div class="d-flex gap-2">
                                            <input type="number" name="jumlah" class="form-control rounded-3" value="1" min="1" max="<?= $p['stok'] ?>" style="width: 80px;">
                                            <button type="submit" name="add" class="btn btn-primary flex-grow-1 fw-bold"><i class="fa-solid fa-cart-plus me-2"></i> Tambah ke Keranjang</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="footer">
        <p>© 2026 <strong>BagasSport</strong> - Website Toko Olahraga</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>