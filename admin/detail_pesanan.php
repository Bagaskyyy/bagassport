<?php
session_start();
require '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil ID Order dari URL
$id_order = isset($_GET['id']) ? $_GET['id'] : '';
if (empty($id_order)) {
    header("Location: pesanan.php");
    exit();
}

// 1. Ambil data utama pesanan & pembeli (Gunakan nama_pembeli & total_bayar)
$query_order = $conn->prepare("SELECT orders.*, customers.nama_pembeli, customers.alamat, customers.nomor_hp 
                               FROM orders 
                               JOIN customers ON orders.id_customer = customers.id_customer 
                               WHERE orders.id_order = ?");
$query_order->execute([$id_order]);
$order = $query_order->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: pesanan.php");
    exit();
}

// 2. Ambil rincian barang (Gunakan nama_barang sesuai image_2ae061.png)
$query_items = $conn->prepare("SELECT order_details.*, products.nama_barang 
                               FROM order_details 
                               JOIN products ON order_details.id_produk = products.id_produk 
                               WHERE order_details.id_order = ?");
$query_items->execute([$id_order]);
$items = $query_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $id_order; ?> | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fbff;
            padding: 40px 20px;
        }

        .card-detail {
            border: none;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: white;
            overflow: hidden;
        }

        .header-detail {
            background: #00a8ff;
            color: white;
            padding: 30px;
        }

        /* Styling tombol agar lebih cantik */
        .btn-back {
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-cetak {
            background-color: #00a8ff;
            color: white;
        }

        .btn-cetak:hover {
            background-color: #0086cc;
            color: white;
        }

        /* Responsive Button Mobile */
        @media (max-width: 575.98px) {
            .w-100-mobile {
                width: 100%;
                display: block;
            }

            .container {
                padding: 20px 10px;
                /* Kurangi padding container di HP agar tidak terlalu sempit */
            }

            body {
                padding: 20px 10px;
            }
        }

        .table thead {
            background-color: #f1f8ff;
            border-bottom: 2px solid #eef2f7;
        }

        @media print {

            .btn-back,
            .no-print {
                display: none;
            }

            body {
                color: black;
                background: white;
                padding: 0;
            }

            .card-detail {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 no-print">
                    <a href="pesanan.php" class="btn btn-light btn-back shadow-sm px-4 w-100-mobile">
                        <i class="fa-solid fa-arrow-left me-2"></i> Kembali
                    </a>
                    <button onclick="window.print()" class="btn btn-cetak btn-back text-white shadow-sm px-4 w-100-mobile">
                        <i class="fa-solid fa-print me-2"></i> Cetak Invoice
                    </button>
                </div>

                <div class="card-detail">
                    <div class="header-detail text-center text-md-start">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h2 class="fw-bold mb-0">INVOICE</h2>
                                <p class="mb-0 opacity-75">Order ID: #<?= $order['id_order']; ?></p>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <h4 class="fw-bold mb-0">Bagas Sport</h4>
                                <p class="mb-0 opacity-75"><?= date('d F Y', strtotime($order['tgl_order'])); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 p-md-5">
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <h6 class="text-muted text-uppercase fw-bold mb-3 small">Alamat Pengiriman:</h6>
                                <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($order['nama_pembeli']); ?></h5>
                                <p class="text-muted mb-1 small"><i class="fa-solid fa-phone me-2"></i> <?= htmlspecialchars($order['nomor_hp']); ?></p>
                                <p class="text-muted small mb-0"><i class="fa-solid fa-location-dot me-2"></i> <?= htmlspecialchars($order['alamat']); ?></p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th class="py-3">Nama Produk</th>
                                        <th class="py-3 text-center">Jumlah</th>
                                        <th class="py-3 text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr class="border-bottom">
                                            <td class="py-4">
                                                <span class="fw-bold text-dark d-block"><?= htmlspecialchars($item['nama_barang']); ?></span>
                                                <small class="text-muted">ID: #<?= $item['id_produk']; ?></small>
                                            </td>
                                            <td class="py-4 text-center"><?= $item['jumlah']; ?></td>
                                            <td class="py-4 text-end fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" class="text-end py-4 fw-bold h5">Total Pembayaran</td>
                                        <td class="text-end py-4 fw-bold h5 text-dark">Rp <?= number_format($order['total_bayar'], 0, ',', '.'); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>