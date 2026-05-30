<?php
session_start();
require '../config/koneksi.php';

// Proteksi Halaman: Hanya Admin (id_level 1) yang bisa mengeksekusi ini
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

// Pastikan ada parameter ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama file gambar dari database sebelum datanya dihapus
    // Ini penting agar file fisik di folder assets/img tidak menumpuk (nyampah)
    $query_gambar = $conn->prepare("SELECT gambar FROM products WHERE id_produk = ?");
    $query_gambar->execute([$id]);
    $data = $query_gambar->fetch(PDO::FETCH_ASSOC);

    // 2. Hapus file gambar asli dari folder jika file tersebut ada
    if ($data && $data['gambar'] != "") {
        $path = "../assets/img/" . $data['gambar'];
        if (file_exists($path)) {
            unlink($path); // Fungsi untuk menghapus file permanen
        }
    }

    // 3. Hapus data produk dari tabel database
    $delete = $conn->prepare("DELETE FROM products WHERE id_produk = ?");
    $delete->execute([$id]);
}

// 4. Setelah selesai, arahkan kembali ke halaman produk dengan status terbaru
header("Location: produk.php");
exit();
?>