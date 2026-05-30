<?php
session_start();
require '../config/koneksi.php';

// Proteksi Kasir: Khusus Level 2
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

// Fitur Update Stok Cepat
if (isset($_POST['update_stok'])) {
    $id_p = $_POST['id_produk'];
    $stok_baru = $_POST['stok'];

    $query = $conn->prepare("UPDATE products SET stok = ? WHERE id_produk = ?");
    if ($query->execute([$stok_baru, $id_p])) {
        echo "<script>alert('Stok berhasil diperbarui!'); window.location='stok_barang.php';</script>";
    }
}

// Ambil semua data produk
$query = $conn->query("SELECT * FROM products ORDER BY nama_barang ASC");
$products = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Barang | Bagas Sport</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS DataTables sesuai layout user.php -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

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

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s ease;
        }

        .nav-link {
            color: #636e72;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-weight: 500;
            text-decoration: none;
            display: block;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--soft-blue);
            color: var(--dark-blue) !important;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
            background: white;
        }

        /* Hilangkan panah sorting DataTables */
        table.dataTable thead .sorting:after,
        table.dataTable thead .sorting:before,
        table.dataTable thead .sorting_asc:after,
        table.dataTable thead .sorting_asc:before,
        table.dataTable thead .sorting_desc:after,
        table.dataTable thead .sorting_desc:before {
            display: none !important;
        }

        table.dataTable thead th {
            background-image: none !important;
            cursor: default !important;
        }

        #tabelStok th,
        #tabelStok td {
            text-align: center !important;
            vertical-align: middle !important;
        }

        .img-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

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
                background: white;
                padding: 15px 20px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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

        .dataTables_filter input {
            border: 1px solid #ddd !important;
            padding: 6px 12px !important;
            border-radius: 10px !important;
            outline: none !important;
        }

        .dataTables_filter input:focus {
            border-color: #00a8ff !important;
            box-shadow: none !important;
        }
    </style>
</head>

<body>

    <div class="overlay" id="overlay"></div>

    <div class="top-navbar d-lg-none">
        <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-futbol"></i> BagasSport</h5>
        <button class="btn btn-light border" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
    </div>

    <div class="sidebar" id="sidebar">
        <div class="text-center mb-5 d-none d-lg-block">
            <h4 class="fw-bold text-primary"><i class="fa-solid fa-futbol"></i> BagasSport</h4>
            <small class="text-muted">Kasir Panel</small>
        </div>
        <div class="d-lg-none text-end mb-4">
            <button class="btn btn-sm btn-danger rounded-circle" id="closeSidebar"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
            <a class="nav-link" href="pesanan.php"><i class="fa-solid fa-cart-shopping me-2"></i> Pesanan</a>
            <a class="nav-link active" href="stok_barang.php"><i class="fa-solid fa-box me-2"></i> Stok Barang</a>
            <hr>
            <a class="nav-link text-danger fw-bold" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Inventori Barang</h3>
            <p class="text-muted small mb-0">Pantau dan kelola stok produk Bagas Sport.</p>
        </div>

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table id="tabelStok" class="table table-hover align-middle">
                    <thead class="table-light text-secondary text-uppercase small">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Sisa Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($products as $p): ?>
                            <tr>
                                <td class="text-muted small"><?= $no++; ?></td>
                                <td>
                                    <!-- Kolom Gambar Terpisah -->
                                    <img src="../assets/img/<?= $p['gambar'] ?>" class="img-thumb" onerror="this.src='https://via.placeholder.com/50'">
                                </td>
                                <td>
                                    <!-- Kolom Nama Barang Terpisah -->
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($p['nama_barang']); ?></span>
                                </td>
                                <td class="fw-bold text-primary">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge px-3 
                                        <?php
                                        if ($p['stok'] <= 10) {
                                            echo 'bg-danger-subtle text-danger';
                                        } elseif ($p['stok'] <= 50) {
                                            echo 'bg-warning-subtle text-warning';
                                        } else {
                                            echo 'bg-success-subtle text-success';
                                        }
                                        ?>">
                                        <?= $p['stok']; ?> Pcs
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary border-0 rounded-3" data-bs-toggle="modal" data-bs-target="#modalStok<?= $p['id_produk']; ?>">
                                        <i class="fa-solid fa-pen-to-square"></i> Update
                                    </button>

                                    <!-- Modal Mini Update Stok -->
                                    <!-- Modal Mini Update Stok -->
                                    <div class="modal fade" id="modalStok<?= $p['id_produk']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content border-0 rounded-4 shadow position-relative">
                                                <!-- Tombol X Close -->
                                                <button type="button"
                                                    class="btn-close position-absolute"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close"
                                                    style="top: 15px; right: 15px; z-index: 10; font-size: 0.8rem;"></button>

                                                <div class="modal-body p-4 text-center">
                                                    <h6 class="fw-bold mb-3">Update Stok</h6>
                                                    <p class="small text-muted mb-3"><?= $p['nama_barang']; ?></p>
                                                    <form method="POST">
                                                        <input type="hidden" name="id_produk" value="<?= $p['id_produk']; ?>">
                                                        <input type="number" name="stok" class="form-control mb-3 text-center fw-bold" value="<?= $p['stok']; ?>" min="0" required>
                                                        <button type="submit" name="update_stok" class="btn btn-primary w-100 rounded-pill">Simpan</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- JS Jquery & DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // --- ATURAN CUSTOM: BATASI 2 ANGKA & HAPUS TITIK-TITIK (...) ---
        $.extend($.fn.dataTable.ext.pager, {
            simple_numbers_no_ellipses: function (page, pages) {
                var numbers = [];
                var buttons = 2; // Hanya tampilkan maksimal 2 angka
                var half = Math.floor(buttons / 2);

                var start = Math.max(0, page - half);
                var end = Math.min(pages, start + buttons);

                if (end - start < buttons) {
                    start = Math.max(0, end - buttons);
                }

                for (var i = start; i < end; i++) {
                    numbers.push(i);
                }

                return ['first', 'previous', numbers, 'next', 'last'];
            }
        });
        // ----------------------------------------------------------------------------

        $(document).ready(function() {
            // Inisialisasi DataTable untuk Pesanan
            if (!$.fn.DataTable.isDataTable('#tabelStok')) {
                $('#tabelStok').DataTable({
                    "retrieve": true,
                    "pagingType": "simple_numbers_no_ellipses",
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json",
                        "searchPlaceholder": "Cari pesanan...",
                        "lengthMenu": "Tampilkan _MENU_ data",
                        "paginate": {
                            "first": "<i class='fa-solid fa-angles-left text-primary'></i>",
                            "previous": "<i class='fa-solid fa-chevron-left text-primary'></i>",
                            "next": "<i class='fa-solid fa-chevron-right text-primary'></i>",
                            "last": "<i class='fa-solid fa-angles-right text-primary'></i>"
                        }
                    },
                    "ordering": false,
                    "columnDefs": [{
                        "className": "text-center",
                        "targets": "_all"
                    }],
                    "pageLength": 10
                });
            }

            // Logika Sidebar
            const btnToggle = document.getElementById('toggleSidebar');
            const btnClose = document.getElementById('closeSidebar');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            function toggleMenu() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            }

            if (btnToggle) btnToggle.onclick = toggleMenu;
            if (btnClose) btnClose.onclick = toggleMenu;
            if (overlay) overlay.onclick = toggleMenu;
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>