<?php
$host = "localhost";
$db   = "bagas_sport";
$user = "root";
$pass = "Mysql@bagas10";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal : " . $e->getMessage());
}
?>