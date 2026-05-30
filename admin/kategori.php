<?php
session_start();
require '../config/koneksi.php';

// Proteksi Halaman: Hanya Admin (id_level 1)
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil semua data kategori dari database
$query = $conn->query("SELECT * FROM categories ORDER BY id_kategori DESC");
$kategori = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Bagas Sport</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS DataTables -->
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

        .btn-add {
            background: var(--primary-blue);
            color: white;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: none;
        }

        .btn-add:hover {
            background: var(--dark-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 168, 255, 0.3);
        }
        
        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px !important;
            /* Kotak melengkung */
            transition: all 0.2s ease-in-out;
            border: none !important;
            margin: 0 4px;
            text-decoration: none;
        }

        /* Efek hover: sedikit membesar dan terang */
        .btn-action:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .btn-edit {
            background-color: #e8f5e9;
            color: #2933be;
        }

        .btn-delete {
            background-color: #ffebee;
            color: #d32f2f;
        }

        /* Menghilangkan panah sorting DataTables agar clean */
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

        /* Meratakan semua isi tabel ke tengah */
        #tabelKategori th,
        #tabelKategori td {
            text-align: center !important;
            vertical-align: middle !important;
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

        /* Membuat Search & Filter DataTables Responsive */
        @media (max-width: 767.98px) {

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: center !important;
                margin-bottom: 15px;
                float: none !important;
            }

            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                /* Biar bar search panjangnya pas di layar HP */
                margin-left: 0 !important;
                margin-top: 5px;
            }
        }

        /* Mempercantik input search */
        .dataTables_filter input {
            border: 1px solid #ddd !important;
            padding: 6px 12px !important;
            border-radius: 10px !important;
            outline: none !important;
        }

        /* Menghilangkan efek biru (outline) saat kotak search diklik */
        .dataTables_filter input:focus {
            outline: none !important;
            box-shadow: none !important;
            border-color: #00a8ff !important;
            /* Biar tetap ada tanda aktif tapi tipis saja sesuai warna tema */
        }
    </style>
</head>

<body>

    <div class="overlay" id="overlay"></div>

    <!-- Top Navbar Mobile (Garis 3) -->
    <div class="top-navbar d-lg-none">
        <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-futbol"></i> BagasSport</h5>
        <button class="btn btn-light border" id="toggleSidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="text-center mb-5 d-none d-lg-block">
            <h4 class="fw-bold text-primary"><i class="fa-solid fa-futbol"></i> BagasSport</h4>
            <small class="text-muted">Administrator</small>
        </div>
        <div class="d-lg-none text-end mb-4">
            <button class="btn btn-sm btn-danger rounded-circle" id="closeSidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
            <a class="nav-link" href="produk.php"><i class="fa-solid fa-box me-2"></i> Kelola Produk</a>
            <a class="nav-link active" href="kategori.php"><i class="fa-solid fa-tags me-2"></i> Kategori</a>
            <a class="nav-link" href="pesanan.php"><i class="fa-solid fa-cart-shopping me-2"></i> Pesanan</a>
            <a class="nav-link" href="user.php"><i class="fa-solid fa-users me-2"></i> Data User</a>
            <hr>
            <a class="nav-link text-danger fw-bold" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header Page Responsive -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Daftar Kategori</h3>
                <p class="text-muted small mb-0">Kelola kelompok barang untuk memudahkan pencarian.</p>
            </div>
            <div>
                <a href="tambah_kategori.php" class="btn-add d-inline-block w-100 text-center">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Kategori
                </a>
            </div>
        </div>

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table id="tabelKategori" class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start">No</th>
                            <th class="border-0">ID Kategori</th>
                            <th class="border-0">Nama Kategori</th>
                            <th class="border-0 text-center rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1; // Nomor urut dinamis
                        foreach ($kategori as $k):
                        ?>
                            <tr>
                                <td class="text-muted small"><?= $no++; ?></td>
                                <td><span class="badge bg-light text-dark border">#<?= $k['id_kategori']; ?></span></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($k['nama_kategori']); ?></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="edit_kategori.php?id=<?= $k['id_kategori']; ?>" 
                                        class="btn-action btn-edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="hapus_kategori.php?id=<?= $k['id_kategori']; ?>" 
                                        class="btn-action btn-delete"
                                            onclick="return confirm('Apakah anda yakin akan menghapus kategori <?= htmlspecialchars($k['nama_kategori']); ?>?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // --- BERIKUT ATURAN CUSTOM BIAR SINKRON DAN BEBAS DARI TITIK-TITIK (...) MENCURIGAKAN ---
        $.extend($.fn.dataTable.ext.pager, {
            simple_numbers_no_ellipses: function (page, pages) {
                var numbers = [];
                var buttons = 2; // Mengunci hanya 2 angka saja yang boleh tampil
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
            // Inisialisasi DataTable untuk Kategori
            if (!$.fn.DataTable.isDataTable('#tabelKategori')) {
                $('#tabelKategori').DataTable({
                    "retrieve": true,
                    "pagingType": "simple_numbers_no_ellipses", // MEMAKAI STRUKTUR BARU
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json",
                        "searchPlaceholder": "Cari kategori...",
                        "lengthMenu": "Tampilkan _MENU_ data",
                        // FORMAT IKON PANAH (<<, <, >, >>) SINKRON DENGAN PRODUK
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

            // Logika Sidebar (Sama dengan Dashboard)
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
</body>

</html>