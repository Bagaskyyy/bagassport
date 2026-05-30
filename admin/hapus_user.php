<?php
session_start();
require '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_GET['id'];

if (!empty($id_user)) {
    try {
        $conn->beginTransaction();

        // 1. Hapus dulu datanya (customers)
        $hapus_customer = $conn->prepare("DELETE FROM customers WHERE id_user = ?");
        $hapus_customer->execute([$id_user]);

        // 2. Baru hapus datanya  (user_login)
        $hapus_user = $conn->prepare("DELETE FROM user_login WHERE id_user = ?");
        $hapus_user->execute([$id_user]);

        $conn->commit();
        echo "<script>alert('data berhasil dihapus!'); window.location='user.php';</script>";

    } catch (Exception $e) {
        $conn->rollBack();
        echo "<script>alert('Gagal menghapus: " . $e->getMessage() . "'); window.location='user.php';</script>";
    }
} else {
    header("Location: user.php");
}
?>