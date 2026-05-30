<?php
session_start();
require '../config/koneksi.php';

// Proteksi Halaman: Hanya Admin (id_level 1)
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

// Query mengambil data dari user_login join level_user sesuai database kamu
$query = $conn->query("SELECT user_login.*, level_user.nama_level 
                       FROM user_login 
                       JOIN level_user ON user_login.id_level = level_user.id_level 
                       ORDER BY user_login.id_level ASC");
$users = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User | Bagas Sport</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS DataTables sesuai layout produk -->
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

        /* Badge Custom Level - Mengikuti style Bagas Sport */
        .badge-admin {
            background-color: #f8f9fa;
            color: #0d6efd;
        }

        .badge-kasir {
            background-color: #fff3cd;
            color: #ffc107;
        }

        .badge-pembeli {
            background-color: #d1e7dd;
            color: #198754;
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

        /* Hilangkan panah sorting DataTables sesuai style produk */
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

        #tabelUser th,
        #tabelUser td {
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

        .dataTables_filter input {
            border: 1px solid #ddd !important;
            padding: 6px 12px !important;
            border-radius: 10px !important;
            outline: none !important;
        }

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

    <div class="top-navbar d-lg-none">
        <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-futbol"></i> BagasSport</h5>
        <button class="btn btn-light border" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
    </div>

    <div class="sidebar" id="sidebar">
        <div class="text-center mb-5 d-none d-lg-block">
            <h4 class="fw-bold text-primary"><i class="fa-solid fa-futbol"></i> BagasSport</h4>
            <small class="text-muted">Administrator</small>
        </div>
        <div class="d-lg-none text-end mb-4">
            <button class="btn btn-sm btn-danger rounded-circle" id="closeSidebar"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
            <a class="nav-link" href="produk.php"><i class="fa-solid fa-box me-2"></i> Kelola Produk</a>
            <a class="nav-link" href="kategori.php"><i class="fa-solid fa-tags me-2"></i> Kategori</a>
            <a class="nav-link" href="pesanan.php"><i class="fa-solid fa-cart-shopping me-2"></i> Pesanan</a>
            <a class="nav-link active" href="user.php"><i class="fa-solid fa-users me-2"></i> Data User</a>
            <hr>
            <a class="nav-link text-danger fw-bold" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <!-- Header Page -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Manajemen User</h3>
                <p class="text-muted small mb-0">Kelola akun admin, kasir, dan customer Bagas Sport.</p>
            </div>
            <div>
                <a href="tambah_user.php" class="btn-add d-inline-block w-100 text-center">
                    <i class="fa-solid fa-user-plus me-2"></i> Tambah User
                </a>
            </div>
        </div>

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table id="tabelUser" class="table table-hover align-middle">
                    <thead class="table-light text-secondary text-uppercase small">
                        <tr>
                            <th>No</th>
                            <th>ID User</th>
                            <th>Username</th>
                            <th>Level Akses</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($users as $u): ?>
                            <tr>
                                <td class="text-muted small"><?= $no++; ?></td>
                                <td><span class="badge bg-light text-dark border">#<?= $u['id_user']; ?></span></td>
                                <td class="fw-semibold"><?= htmlspecialchars($u['username']); ?></td>
                                <td>
                                    <?php
                                    $badgeClass = 'bg-secondary-subtle text-secondary';
                                    if ($u['id_level'] == 1) $badgeClass = 'badge-admin';
                                    if ($u['id_level'] == 2) $badgeClass = 'badge-kasir';
                                    if ($u['id_level'] == 3) $badgeClass = 'badge-pembeli';
                                    ?>
                                    <span class="badge px-3 <?= $badgeClass; ?>">
                                        <?= ucfirst($u['nama_level']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="edit_user.php?id=<?= $u['id_user']; ?>" class="btn-action btn-edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <?php if ($u['id_user'] != $_SESSION['id_user']): ?>
                                            <a href="hapus_user.php?id=<?= $u['id_user']; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus user <?= htmlspecialchars($u['username']); ?>?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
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
            // Inisialisasi DataTable untuk Data User
            if (!$.fn.DataTable.isDataTable('#tabelUser')) {
                $('#tabelUser').DataTable({
                    "retrieve": true,
                    "pagingType": "simple_numbers_no_ellipses", // Pakai plugin custom tanpa titik-titik
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json",
                        "searchPlaceholder": "Cari user...",
                        "lengthMenu": "Tampilkan _MENU_ data",
                        // Set panah pekat <<, <, >, >> biar seragam sama halaman produk & kategori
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>