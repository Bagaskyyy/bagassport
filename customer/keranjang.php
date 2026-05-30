<?php
session_start();
require '../config/koneksi.php';

// Proteksi Customer
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
$total_belanja = 0;

// Logika Hapus Item
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id_hapus]);
    header("Location: keranjang.php");
    exit();
}

$nomor_admin = "6282244001561"; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | Bagas Sport</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary-blue: #00a8ff; --dark-blue: #007bff; }
        body { font-family: 'Poppins', sans-serif; background-color: #f8fbff; }
        .kosong {color: #dadada;}
        .card-keranjang { border: none; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); background: white; }
        .img-cart { width: 70px; height: 70px; object-fit: cover; border-radius: 12px; }
        .btn-wa { 
            background: #25d366; color: white; border-radius: 12px; font-weight: 600; 
            transition: 0.3s; border: none; padding: 12px; width: 100%; 
            text-decoration: none; display: inline-block; text-align: center; 
        }
        .btn-wa:hover { background: #128c7e; color: white; transform: translateY(-2px); }
        .btn-back { background: white; color: var(--primary-blue); border: none; width: 45px; height: 45px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex align-items-center mb-4">
        <a href="dashboard.php" class="btn btn-back d-flex align-items-center justify-content-center me-3 text-primary">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h3 class="fw-bold mb-0">Keranjang Belanja</h3>
    </div>

    <div class="row g-4 ">
        <!-- List Produk di Keranjang -->
        <div class="col-lg-8 ">
            <div class="card card-keranjang p-4 ">
                <?php if(empty($keranjang)): ?>
                    <div class="kosong text-center py-5 ">
                        <i class="fa-solid fa-cart-shopping fa-3x mb-3"></i>
                        <p class="text-muted">Wah, keranjangmu masih kosong nih.</p>
                        <a href="dashboard.php" class="btn btn-primary rounded-pill px-4">Mulai Belanja</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-secondary small">
                                    <th>Produk</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $pesan_wa = "Halo Bagas Sport! 👋\nSaya ingin memesan:\n";
                                foreach ($keranjang as $id => $item): 
                                    $subtotal = $item['harga'] * $item['jumlah'];
                                    $total_belanja += $subtotal;
                                    $pesan_wa .= "- *" . $item['nama_barang'] . "* (" . $item['jumlah'] . "x)\n";
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/img/<?= $item['gambar'] ?>" class="img-cart me-3" onerror="this.src='https://via.placeholder.com/70'">
                                            <span class="fw-bold text-dark"><?= $item['nama_barang'] ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center text-muted small">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td class="text-center fw-semibold"><?= $item['jumlah'] ?></td>
                                    <td class="text-end fw-bold text-primary">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                    <td class="text-end">
                                        <a href="keranjang.php?hapus=<?= $id ?>" class="text-danger p-2"><i class="fa-solid fa-trash-can"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ringkasan Bayar & Checkout -->
        <?php if(!empty($keranjang)): ?>
        <div class="col-lg-4">
            <div class="card card-keranjang p-4 shadow-sm">
                <h5 class="fw-bold mb-4 text-dark">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between mb-3 text-muted">
                    <span>Total Harga</span>
                    <span>Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
                </div>
                <hr class="text-muted">
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total Bayar</span>
                    <span class="fw-bold text-primary fs-4">Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
                </div>

                <!-- Hidden Input untuk AJAX -->
                <input type="hidden" id="total_bayar" value="<?= $total_belanja ?>">
                
                <button type="button" onclick="checkoutWA()" class="btn-wa">
                    <i class="fa-brands fa-whatsapp me-2"></i> Checkout via WhatsApp
                </button>
                <p class="text-center text-muted small mt-3 mb-0">Pesanan akan tersimpan otomatis di sistem.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function checkoutWA() {
    const total = document.getElementById('total_bayar').value;
    
    // 1. Simpan ke database via AJAX sebelum buka WA
    fetch('proses_checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'total_bayar=' + total
    })
    .then(response => response.text())
    .then(id_order => {
        // 2. Format Pesan WA
        let pesan = `<?= isset($pesan_wa) ? $pesan_wa : '' ?>`;
        // 
        pesan += `\n*Total Bayar: Rp ${new Intl.NumberFormat('id-ID').format(total)}*`;
        pesan += `\n*Order ID: #${id_order}*`;
        pesan += `\n\nMohon info proses selanjutnya ya, min!`;

        const linkWA = "https://api.whatsapp.com/send?phone=<?= $nomor_admin ?>&text=" + encodeURIComponent(pesan);
        
        // 3. Eksekusi: Buka WA & Balik ke Dashboard
        window.open(linkWA, '_blank');
        window.location.href = 'dashboard.php';
    })
    .catch(error => {
        alert("Gagal memproses pesanan. Silakan coba lagi.");
        console.error('Error:', error);
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>