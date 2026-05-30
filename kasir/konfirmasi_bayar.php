<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['id_level'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

$id_order = $_GET['id'];

try {
    $conn->beginTransaction();

    // 1. Update status order jadi Selesai
    $update_order = $conn->prepare("UPDATE orders SET status = 'Selesai' WHERE id_order = ?");
    $update_order->execute([$id_order]);

    // 2. Ambil detail produk yang dibeli untuk memotong stok
    $get_details = $conn->prepare("SELECT id_produk, jumlah FROM order_details WHERE id_order = ?");
    $get_details->execute([$id_order]);
    $items = $get_details->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as $item) {
        $id_p = $item['id_produk'];
        $qty  = $item['jumlah'];

        // 3. Eksekusi potong stok di tabel products
        $update_stok = $conn->prepare("UPDATE products SET stok = stok - ? WHERE id_produk = ?");
        $update_stok->execute([$qty, $id_p]);
    }

    $conn->commit();
    echo "<script>alert('Pesanan #$id_order Berhasil Diselesaikan!'); window.location='pesanan.php';</script>";

} catch (Exception $e) {
    $conn->rollBack();
    echo "Gagal: " . $e->getMessage();
}
?>