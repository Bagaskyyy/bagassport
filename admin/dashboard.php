<?php
session_start();
require '../config/koneksi.php';

// Proteksi Halaman: Hanya Admin (id_level 1)
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$username = $_SESSION['username'];

// Statistik data
$count_produk = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$count_kategori = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$count_user = $conn->query("SELECT COUNT(*) FROM user_login")->fetchColumn();
// Menghitung total order (semua status)
$count_order = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Bagas Sport</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary-blue: #00a8ff;
            --dark-blue: #007bff;
            --soft-blue: #e3f2fd;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fbff;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: white;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
            padding: 30px 20px;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .nav-link {
            color: #636e72;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--soft-blue);
            color: var(--dark-blue) !important;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s ease;
        }

        /* Navbar Mobile */
        .top-navbar {
            display: none;
            background: white;
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Responsive Settings */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }

            .sidebar.active {
                margin-left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .top-navbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                position: sticky;
                top: 0;
                z-index: 999;
            }

            .overlay {
                display: none;
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.3);
                z-index: 998;
            }

            .overlay.active {
                display: block;
            }
        }

        .stat-card {
            border: none;
            border-radius: 20px;
            padding: 25px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        .bg-blue {
            background: #e3f2fd;
            color: #007bff;
        }
        .bg-purple {
            background: #fae3fd;
            color: #a700c9;
        }

        .bg-green {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .bg-orange {
            background: #fff3e0;
            color: #ef6c00;
        }
    </style>
</head>

<body>

    <!-- Overlay untuk mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Top Navbar Mobile -->
    <div class="top-navbar">
        <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-futbol"></i> BagasSport</h5>
        <button class="btn btn-light border shadow-sm" id="toggleSidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="text-center mb-5 d-none d-lg-block">
            <h4 class="fw-bold text-primary"><i class="fa-solid fa-futbol"></i> BagasSport</h4>
            <small class="text-muted">Administrator</small>
        </div>

        <!-- Tombol Close di Sidebar (Mobile Only) -->
        <div class="d-lg-none text-end mb-4">
            <button class="btn btn-sm btn-danger rounded-circle" id="closeSidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
            <a class="nav-link" href="produk.php"><i class="fa-solid fa-box me-2"></i> Kelola Produk</a>
            <a class="nav-link" href="kategori.php"><i class="fa-solid fa-tags me-2"></i> Kategori</a>
            <a class="nav-link" href="pesanan.php"><i class="fa-solid fa-cart-shopping me-2"></i> Pesanan</a>
            <a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i> Data User</a>
            <hr>
            <a class="nav-link text-danger fw-bold" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="mb-5">
            <h3 class="fw-bold mb-1">Overview Dashboard</h3>
            <p class="text-muted small">Halo, <strong><?= htmlspecialchars($username); ?></strong>. Selamat mengelola toko!</p>
        </div>

        <div class="row g-4">
            <!-- Klik menuju Produk -->
            <div class="col-6 col-md-4 col-lg-3">
                <a href="produk.php" class="text-decoration-none text-dark">
                    <div class="card stat-card shadow-sm h-100 border-0">
                        <div class="icon-box bg-blue"><i class="fa-solid fa-box"></i></div>
                        <small class="text-muted d-block mb-1">Produk</small>
                        <h3 class="fw-bold mb-0"><?= $count_produk; ?></h3>
                    </div>
                </a>
            </div>

            <!-- Klik menuju Kategori -->
            <div class="col-6 col-md-4 col-lg-3">
                <a href="kategori.php" class="text-decoration-none text-dark">
                    <div class="card stat-card shadow-sm h-100 border-0">
                        <div class="icon-box bg-purple"><i class="fa-solid fa-tags"></i></div>
                        <small class="text-muted d-block mb-1">Kategori</small>
                        <h3 class="fw-bold mb-0"><?= $count_kategori; ?></h3>
                    </div>
                </a>
            </div>

            <!-- Klik menuju Pesanan -->
            <div class="col-6 col-md-12 col-lg-3">
                <a href="pesanan.php" class="text-decoration-none text-dark">
                    <div class="card stat-card shadow-sm h-100 border-0">
                        <div class="icon-box bg-orange"><i class="fa-solid fa-file-invoice"></i></div>
                        <small class="text-muted d-block mb-1">Total Transaksi</small>
                        <h3 class="fw-bold mb-0"><?= $count_order; ?></h3>
                    </div>
                </a>
            </div>

            <!-- Klik menuju User -->
            <div class="col-6 col-md-4 col-lg-3">
                <a href="user.php" class="text-decoration-none text-dark">
                    <div class="card stat-card shadow-sm h-100 border-0">
                        <div class="icon-box bg-green"><i class="fa-solid fa-users"></i></div>
                        <small class="text-muted d-block mb-1">User</small>
                        <h3 class="fw-bold mb-0"><?= $count_user; ?></h3>
                    </div>
                </a>
            </div>
        </div>

        <div class="mt-5 p-4 bg-white shadow-sm rounded-4 border-0">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>Sistem Informasi</h5>
            <p class="text-muted mb-0 small">Dashboard ini merangkum seluruh aktivitas di <strong>Bagas Sport</strong>. Klik menu di samping untuk mulai mengelola stok produk atau memantau transaksi yang masuk melalui WhatsApp.</p>
        </div>
    </div>

    <script>
        const btnToggle = document.getElementById('toggleSidebar');
        const btnClose = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function toggleMenu() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        btnToggle.onclick = toggleMenu;
        btnClose.onclick = toggleMenu;
        overlay.onclick = toggleMenu;
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>