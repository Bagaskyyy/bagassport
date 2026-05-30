<?php
session_start();
require 'config/koneksi.php';

// Ambil data kategori untuk Icon-Box
$query_kat = $conn->query("SELECT * FROM categories");
$kategori = $query_kat->fetchAll(PDO::FETCH_ASSOC);

// Cek apakah user sedang memilih kategori tertentu via URL
$id_kat_pilihan = isset($_GET['id_kategori']) ? $_GET['id_kategori'] : null;

$produk = [];
$nama_kategori_pilihan = "";

if ($id_kat_pilihan) {
    // Ambil produk sesuai kategori yang dipilih
    $stmt = $conn->prepare("SELECT * FROM products WHERE id_kategori = ? ORDER BY id_produk DESC");
    $stmt->execute([$id_kat_pilihan]);
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Cari nama kategori yang dipilih untuk judul section produk
    foreach ($kategori as $k) {
        if ($k['id_kategori'] == $id_kat_pilihan) {
            $nama_kategori_pilihan = $k['nama_kategori'];
            break;
        }
    }
}

$is_login = isset($_SESSION['login']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagas Sport | Toko Olahraga Terlengkap</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-blue: #00a8ff;
            --dark-blue: #007bff;
            --soft-blue: #dbf0ff;
            --text-dark: #2d3436;
        }

        body { font-family: 'Poppins', sans-serif; background-color: #f5f9ff; color: var(--text-dark); }

        /* Navbar Tetap Putih Bersih */
        .navbar { background-color: white !important; box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05); padding: 15px 0; }
        .navbar-brand { font-size: 1.5rem; color: var(--dark-blue) !important; }

        /* HERO SECTION - TETAP PAKAI PUNYAMU */
        .hero {
            background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
            padding: 100px 0;
            color: white;
            border-radius: 0 0 50px 50px;
            text-align: center;
        }

        .btn-custom-utama {
            margin-top: 10px;
            background-color: white;
            color: #0d6efd;
            border: 2px solid #0d6efd;
            transition: 0.3s ease;
        }

        .btn-custom-utama:hover {
            background-color: #ffffff;
            border: 2px solid #0d6efd;
            color: #2d3436;
        }

        /* DESAIN KATEGORI ICON-BOX KAMU */
        .category-link { text-decoration: none; color: inherit; }
        .category-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: white;
            padding: 30px;
            text-align: center;
        }
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 123, 255, 0.1) !important;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background-color: var(--soft-blue);
            color: var(--primary-blue);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }

        /* CARD PRODUK */
        .card-product { border: none; border-radius: 20px; background: white; transition: 0.3s; overflow: hidden; }
        .img-product { width: 100%; height: 180px; object-fit: cover; }

        .footer { background-color: white; padding: 40px 0; text-align: center; border-top: 1px solid #eee; margin-top: 50px; color: #888; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero { padding: 60px 20px; border-radius: 0 0 30px 30px; }
            .hero h1 { font-size: 1.8rem; }
            .icon-box { width: 60px; height: 60px; font-size: 1.5rem; }
            .category-card { padding: 20px; }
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
        
        @media screen and (max-width: 576px) {

            .footer {
                font-size: 15px;
                
            }

        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fa-solid fa-futbol"></i> BagasSport
            </a>
            <div class="ms-auto">
                <?php if($is_login): ?>
                    <a class="btn btn-danger rounded-pill px-4" href="auth/logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary rounded-pill px-4 fw-bold" href="auth/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero shadow-sm">
        <div class="container">
            <h1 class="fw-bold">Selamat Datang di BagasSport</h1>
            <p>Toko olahraga modern dengan kualitas premium dan harga minimalis.</p>
            <?php if(!$is_login): ?>
                <a href="auth/login.php" class="btn btn-custom-utama btn-lg px-5 rounded-pill fw-bold shadow">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>
                    Login Sekarang
                </a>
            <?php endif; ?>
        </div>
    </section>

    <div class="container my-5">
        <h2 class="text-center mb-5 fw-bold">Kategori Produk</h2>
        <div class="row g-4 justify-content-center">
            <?php foreach ($kategori as $k): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="index.php?id_kategori=<?= $k['id_kategori']; ?>#produk-section" class="category-link">
                        <div class="card shadow-sm category-card h-100 border-0 <?= ($id_kat_pilihan == $k['id_kategori']) ? 'border border-primary' : '' ?>">
                            <div class="icon-box">
                                <?php
                                $nama = strtolower($k['nama_kategori']);
                                $icon = (stripos($nama, 'sepatu') !== false) ? "fa-shoe-prints" : 
                                        ((stripos($nama, 'bola') !== false) ? "fa-futbol" : 
                                        ((stripos($nama, 'jersey') !== false) ? "fa-shirt" : "fa-mitten"));
                                ?>
                                <i class="fa-solid <?= $icon; ?>"></i>
                            </div>
                            <h5 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($k['nama_kategori']); ?></h5>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="produk-section">
            <?php if ($id_kat_pilihan): ?>
                <div class="pt-5 mt-5 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold m-0 text-primary">Koleksi <?= $nama_kategori_pilihan ?></h3>
                        <a href="index.php" class="btn btn-sm btn-light rounded-pill px-3">Tutup X</a>
                    </div>
                    
                    <div class="row g-3">
                        <?php if (empty($produk)): ?>
                            <div class="col-12 text-center py-5 text-muted">
                                <p>Belum ada produk untuk kategori ini.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($produk as $p): ?>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card card-product shadow-sm h-100">
                                        <img src="assets/img/<?= $p['gambar'] ?>" class="img-product" onerror="this.src='https://via.placeholder.com/300x200'">
                                        <div class="card-body p-3 text-center">
                                            <h6 class="fw-bold mb-1 text-truncate"><?= $p['nama_barang'] ?></h6>
                                            <p class="text-primary fw-bold mb-3 small">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                                            
                                            <?php if($is_login): ?>
                                                <a href="customer/pesan.php?id=<?= $p['id_produk'] ?>" class="btn btn-primary w-100 rounded-pill btn-sm fw-bold">Pesan Sekarang</a>
                                            <?php else: ?>
                                                <a href="auth/login.php" class="btn btn-outline-primary w-100 rounded-pill btn-sm fw-bold">Pesan Sekarang</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <p>© 2026 <strong>BagasSport</strong> - Website Toko Olahraga</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>