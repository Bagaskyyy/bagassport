<?php
require '../config/koneksi.php';

$id = $_GET['id'];

$query = $conn->prepare("
SELECT p.*, c.nama_kategori
FROM products p
JOIN categories c
ON p.id_kategori = c.id_kategori
WHERE p.id_produk = ?
");

$query->execute([$id]);

$d = $query->fetch(PDO::FETCH_ASSOC);

if(!$d){
    echo "Product tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Detail Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body style="background-color:#f4f9ff;">

<div class="container my-5">

    <div class="card shadow border-0 p-4">

        <div class="row align-items-center">

            <div class="col-md-5 text-center">

                <?php if(!empty($d['gambar'])): ?>

                    <img
                    src="../assets/img/<?= $d['gambar']; ?>"
                    class="img-fluid rounded shadow"
                    style="max-height:400px; object-fit:cover;">

                <?php else: ?>

                    <img
                    src="../assets/img/default.jpg"
                    class="img-fluid rounded shadow"
                    style="max-height:400px; object-fit:cover;">

                <?php endif; ?>

            </div>

            <div class="col-md-7">

                <span class="badge bg-primary mb-3 fs-6">

                    <?= $d['nama_kategori']; ?>

                </span>

                <h2 class="fw-bold">

                    <?= $d['nama_barang']; ?>

                </h2>

                <h3 class="text-primary my-4">

                    Rp <?= number_format($d['harga']); ?>

                </h3>

                <p class="fs-5">

                    <i class="fa-solid fa-box"></i>

                    Stok :
                    <strong><?= $d['stok']; ?></strong>

                </p>

                <hr>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="products.php"
                    class="btn btn-secondary">

                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali

                    </a>

                    <a href="edit_product.php?id=<?= $d['id_produk']; ?>"
                    class="btn btn-warning">

                        <i class="fa-solid fa-pen"></i>
                        Edit

                    </a>

                    <a href="hapus_product.php?id=<?= $d['id_produk']; ?>"
                    class="btn btn-danger"
                    onclick="return confirm('Yakin ingin hapus product?')">

                        <i class="fa-solid fa-trash"></i>
                        Hapus

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>