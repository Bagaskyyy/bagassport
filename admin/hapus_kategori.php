<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Opsional: Cek dulu apakah kategori ini sedang dipakai oleh produk
    // Kalau mau aman, jangan hapus kategori yang masih ada produknya
    
    $delete = $conn->prepare("DELETE FROM categories WHERE id_kategori = ?");
    $delete->execute([$id]);
}

header("Location: kategori.php");
exit();