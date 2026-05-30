<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login']) || empty($_SESSION['keranjang'])) {
    echo "Gagal: Sesi habis atau keranjang kosong.";
    exit();
}

$id_user_login = $_SESSION['id_user'];

// Cari id_customer sesuai image_cccf79.png
$stmt_cust = $conn->prepare("SELECT id_customer FROM customers WHERE id_user = ?");
$stmt_cust->execute([$id_user_login]);
$data_cust = $stmt_cust->fetch(PDO::FETCH_ASSOC);

if (!$data_cust) {
    echo "Error: Profil pelanggan tidak ditemukan.";
    exit();
}

$id_customer = $data_cust['id_customer'];
$total_bayar = $_POST['total_bayar'];
$tgl_order = date('Y-m-d');
$status = 'Pending';

try {
    $conn->beginTransaction();

    $query_order = $conn->prepare("INSERT INTO orders (id_customer, tgl_order, total_bayar, status) VALUES (?, ?, ?, ?)");
    $query_order->execute([$id_customer, $tgl_order, $total_bayar, $status]);
    $id_order = $conn->lastInsertId();

    // ... bagian atas sama ...

    foreach ($_SESSION['keranjang'] as $id_produk => $item) {
        $qty = $item['jumlah'];
        $harga = $item['harga'];
        $subtotal = $qty * $harga; // <--- Tambahkan variabel hitung ini

        // Update query agar memasukkan kolom sub_total (sesuaikan nama kolom di DB-mu)
        $query_detail = $conn->prepare("INSERT INTO order_details (id_order, id_produk, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
        $query_detail->execute([$id_order, $id_produk, $qty, $harga, $subtotal]);
    }

    // ... bagian bawah sama ...

    $conn->commit();
    unset($_SESSION['keranjang']);
    echo $id_order; // Balikkan ID ke AJAX untuk link WA

} catch (Exception $e) {
    $conn->rollBack();
    echo "Gagal: " . $e->getMessage();
}
