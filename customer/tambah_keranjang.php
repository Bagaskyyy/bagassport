<?php
session_start();
require '../config/koneksi.php';

if (isset($_POST['add'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;

    $query = $conn->prepare("SELECT * FROM products WHERE id_produk = ?");
    $query->execute([$id_produk]);
    $p = $query->fetch(PDO::FETCH_ASSOC);

    if ($p) {
        if ($p['stok'] < $jumlah) {
            echo "<script>alert('Stok tidak cukup!'); window.location='dashboard.php';</script>";
            exit();
        }

        $item = [
            'id_produk' => $p['id_produk'],
            'nama_barang' => $p['nama_barang'],
            'harga' => $p['harga'], // <--- HARGA DISIMPAN DI SINI
            'gambar' => $p['gambar'],
            'jumlah' => $jumlah
        ];

        if (isset($_SESSION['keranjang'][$id_produk])) {
            $_SESSION['keranjang'][$id_produk]['jumlah'] += $jumlah;
        } else {
            $_SESSION['keranjang'][$id_produk] = $item;
        }
        header("Location: dashboard.php");
    }
}
?>