<?php
session_start();
require '../config/koneksi.php';

// Proteksi Kasir: Khusus Level 2
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil data statistik untuk dashboard
$jml_produk = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$jml_pesanan_pending = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$jml_pesanan_selesai = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'Selesai'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-blue: #00a8ff;
            --soft-bg: #f8fbff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--soft-bg);
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            background: white;
            min-height: 100vh;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 1050;
        }

        .nav-link {
            color: #636e72;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 10px;
            transition: 0.3s;
            margin-bottom: 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--primary-blue);
            color: white !important;
        }

        .stat-card {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            overflow: hidden;
            background: white;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-shape {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Mobile Sidebar Logic (Slide from Left) */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                width: 280px;
            }

            .sidebar.active {
                left: 0;
            }
        }

        /* Toggle Button Position - Pojok Kanan Atas */
        .toggle-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #333;
            padding: 5px 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .toggle-btn {
                display: block;
            }
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1040;
        }

        .sidebar-overlay.active {
            display: block;
        }

        .btn-sm-wide {
            min-width: 270px;
            font-size: 0.9rem;
        }

        @media (max-width: 576px) {
            .btn-sm-wide {
                width: 100%;
                min-width: unset;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar-overlay" id="overlay"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-4" id="sidebar">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <h4 class="fw-bold text-primary mb-0"><i class="fa-solid fa-futbol me-2"></i>BagasSport</h4>
                    <i class="fa-solid fa-xmark d-md-none fs-4 text-muted" id="close-sidebar" style="cursor:pointer;"></i>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
                    <a class="nav-link" href="pesanan.php"><i class="fa-solid fa-cart-shopping me-2"></i> Pesanan</a>
                    <a class="nav-link" href="stok_barang.php"><i class="fa-solid fa-box me-2"></i> Stok Barang</a>
                    <hr>
                    <a class="nav-link text-danger" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4 p-md-5">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start mb-5">
                    <div>
                        <h2 class="fw-bold mb-0">Halo, <?= htmlspecialchars($_SESSION['username']); ?>!</h2>
                        <p class="text-muted small">Selamat datang di Panel Kasir Bagas Sport.</p>
                    </div>

                    <!-- Tombol Menu di Kanan -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end d-none d-md-block">
                            <p class="mb-0 fw-semibold small"><?= date('l, d F Y'); ?></p>
                            <span class="badge bg-primary rounded-pill px-3" style="font-size: 0.7rem;">Kasir Aktif</span>
                        </div>
                        <i class="fa-solid fa-bars toggle-btn" id="menu-toggle"></i>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-4">
                        <div class="card stat-card shadow-sm p-3 p-md-4 text-center text-md-start">
                            <div class="d-md-flex align-items-center">
                                <div class="icon-shape bg-primary text-white mx-auto mx-md-0 mb-2 mb-md-0 me-md-3"><i class="fa-solid fa-boxes-stacked"></i></div>
                                <div>
                                    <p class="text-muted small mb-0">Produk</p>
                                    <h4 class="fw-bold mb-0"><?= $jml_produk ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card stat-card shadow-sm p-3 p-md-4 text-center text-md-start">
                            <div class="d-md-flex align-items-center">
                                <div class="icon-shape bg-warning text-white mx-auto mx-md-0 mb-2 mb-md-0 me-md-3"><i class="fa-solid fa-clock"></i></div>
                                <div>
                                    <p class="text-muted small mb-0">Pending</p>
                                    <h4 class="fw-bold mb-0 text-warning"><?= $jml_pesanan_pending ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card stat-card shadow-sm p-3 p-md-4 text-center text-md-start">
                            <div class="d-md-flex align-items-center">
                                <div class="icon-shape bg-success text-white mx-auto mx-md-0 mb-2 mb-md-0 me-md-3"><i class="fa-solid fa-circle-check"></i></div>
                                <div>
                                    <p class="text-muted small mb-0">Selesai</p>
                                    <h4 class="fw-bold mb-0 text-success"><?= $jml_pesanan_selesai ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Box -->
                <div class="card border-0 rounded-4 p-4 text-center bg-white shadow-sm">
                    <h4 class="fw-bold mb-2">Manajemen Transaksi</h4>
                    <p class="text-muted mb-3 small">Kelola semua pesanan WhatsApp di sini.</p>
                    <div class="d-flex justify-content-center">
                        <a href="pesanan.php" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm btn-sm-wide">
                            <i class="fa-solid fa-clipboard-list me-2"></i> Buka Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const closeSidebar = document.getElementById('close-sidebar');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        closeSidebar.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>