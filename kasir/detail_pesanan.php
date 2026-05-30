<?php
session_start();
require '../config/koneksi.php';

// Proteksi Kasir: Hanya level 2 yang bisa akses
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

$id_order = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id_order)) {
    header("Location: pesanan.php");
    exit();
}

// FIX: Pastikan semua kolom yang dibutuhkan (termasuk tgl_order/tanggal_order) dipanggil
// Sesuaikan nama kolom 'tanggal_order' dengan yang ada di database kamu
$query_order = $conn->prepare("SELECT o.id_order, o.total_bayar, o.status, o.tgl_order, c.nama_pembeli, c.alamat, c.nomor_hp 
                               FROM orders o 
                               JOIN customers c ON o.id_customer = c.id_customer 
                               WHERE o.id_order = ?");
$query_order->execute([$id_order]);
$d_order = $query_order->fetch(PDO::FETCH_ASSOC);

if (!$d_order) {
    echo "Data pesanan tidak ditemukan!";
    exit();
}

$query_items = $conn->prepare("SELECT od.*, p.nama_barang, p.gambar 
                                 FROM order_details od 
                                 JOIN products p ON od.id_produk = p.id_produk 
                                 WHERE od.id_order = ?");
$query_items->execute([$id_order]);
$items = $query_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $id_order ?> | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Global Styles */
        :root {
            --primary-blue: #00a8ff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fbff;
        }

        .card-detail {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .img-product {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
        }

        .d-print-block {
            display: none;
        }

        /* Print Optimization (1 Halaman & Hitam Putih) */
        @media print {

            .no-print,
            .btn,
            .sidebar,
            .top-navbar,
            .img-product {
                display: none !important;
            }

            body {
                background-color: white !important;
                color: #000 !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 14px;
            }

            /* Container & Card Layout */
            .container {
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px 40px !important;
                margin: 0 !important;
            }

            .card-detail {
                box-shadow: none !important;
                border: 1px solid #949494 !important;
                border-radius: 12px !important;
                margin-bottom: 10px !important;
                padding: 15px 25px !important;
            }

            /* Force 1 Column Layout */
            .row {
                display: block !important;
            }

            .col-md-4,
            .col-md-8 {
                width: 100% !important;
                padding: 0 !important;
            }

            /* Typography & Colors */
            .text-primary,
            .fw-bold,
            h2,
            h3,
            h4,
            h5,
            h6,
            .nav-link,
            span {
                color: #000 !important;
            }

            hr {
                border-top: 2px solid #000 !important;
                opacity: 1 !important;
                margin: 10px 0 !important;
            }

            /* Table Styling */
            .table td,
            .table th {
                padding: 10px 5px !important;
                border-bottom: 1px solid #eee !important;
                color: #000 !important;
            }

            table th {
                background-color: #eee !important;
            }

            .table-light {
                background-color: #f9f9f9 !important;
            }

            /* Utilities */
            .d-print-block {
                display: block !important;
            }

            .mb-5,
            .mb-4 {
                margin-bottom: 10px !important;
            }
        }
    </style>
</head>

<body>

    <div class="container py-4">
        <!-- Header Khusus Print -->
        <!-- Bagian Header Invoice di dalam d-print-block -->
        <div class="d-print-block mb-3">
            <div class="text-center">
                <h2 class="fw-bold text-dark mb-0">BAGAS SPORT</h2>
                <p class="small mb-0">Perlengkapan Olahraga & Jersey Berkualitas - Malang</p>
                <p class="small mb-0">WhatsApp: 0812-xxxx-xxxx</p>
            </div>
            <hr style="border-top: 2px solid #000; opacity: 1;">

            <!-- Tambahkan text-end di sini agar mepet kanan -->
            <div class="text-end">
                <h4 class="fw-bold mb-1">INVOICE PENJUALAN #<?= $id_order ?></h4>
                <p class="small text-muted"><?= date('d F Y', strtotime($d_order['tgl_order'])) ?></p>
            </div>
        </div>

        <!-- Tombol Navigasi (Hanya di Layar) -->
        <div class="mt-3 mb-4 d-flex align-items-center justify-content-between no-print">
            <div class="d-flex align-items-center">
                <a href="pesanan.php" class="btn btn-light rounded-circle me-3 shadow-sm"><i class="fa-solid fa-arrow-left"></i></a>
<h3 class="fw-bold mb-0 ms-auto">Detail Pesanan #<?= $id_order ?></h3>            </div>
            <button onclick="window.print()" class="btn btn-primary px-4 rounded-pill fw-bold shadow">
                <i class="fa-solid fa-print me-2"></i> Cetak Invoice
            </button>
        </div>

        <div class="row g-3">
            <!-- Info Pelanggan -->
            <div class="col-md-4">
                <div class="card card-detail p-4 mb-3">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi Pelanggan</h6>
                    <div class="mb-2">
                        <label class="text-muted small text-uppercase d-block" style="font-size: 10px;">Nama</label>
                        <span class="fw-bold" style="font-size: 16px;"><?= htmlspecialchars($d_order['nama_pembeli']) ?></span>
                    </div>
                    <div class="mb-2">
                        <label class="text-muted small text-uppercase d-block" style="font-size: 10px;">WhatsApp</label>
                        <span class="fw-bold text-success"><?= htmlspecialchars($d_order['nomor_hp']) ?></span>
                    </div>
                    <div>
                        <label class="text-muted small text-uppercase d-block" style="font-size: 10px;">Alamat</label>
                        <span class="fw-bold" style="font-size: 13px;"><?= nl2br(htmlspecialchars($d_order['alamat'])) ?></span>
                    </div>
                </div>

                <div class="card card-detail p-4 no-print">
                    <h6 class="fw-bold mb-2">Status Pembayaran</h6>
                    <span class="badge rounded-pill p-2 w-100 <?= $d_order['status'] == 'Pending' ? 'bg-warning text-dark' : 'bg-success' ?>">
                        <?= strtoupper($d_order['status']) ?>
                    </span>
                </div>
            </div>

            <!-- Tabel Barang -->
            <div class="col-md-8">
                <div class="card card-detail p-4">
                    <h6 class="fw-bold mb-3 border-bottom pb-2">Rincian Belanja</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr class="small text-uppercase">
                                    <th>Produk</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="../assets/img/<?= $item['gambar'] ?>" class="img-product me-2 no-print" onerror="this.src='https://via.placeholder.com/50'">
                                                <span class="fw-bold"><?= htmlspecialchars($item['nama_barang']) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                        <td class="text-center"><?= $item['jumlah'] ?></td>
                                        <td class="text-end fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold pt-4 fs-6">TOTAL PEMBAYARAN</td>
                                    <td class="text-end fw-bold pt-4 fs-6 text-primary">Rp <?= number_format($d_order['total_bayar'], 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Footer / Tanda Tangan Khusus Print -->
                    <div class="d-print-block mt-4 pt-3 border-top">
                        <!-- Tambahkan d-flex dan justify-content-between agar pasti kanan-kiri -->
                        <div class="d-flex justify-content-between text-center">
                            <div style="width: 40%;">
                                <p class="mb-5">Penerima,</p>
                                <p class="fw-bold mb-0">( <?= htmlspecialchars($d_order['nama_pembeli']) ?> )</p>
                            </div>
                            <div style="width: 40%;">
                                <p class="mb-5">Kasir Bagas Sport,</p>
                                <p class="fw-bold mb-0">( <?= htmlspecialchars($_SESSION['username']) ?> )</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>