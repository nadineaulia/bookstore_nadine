<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];

if (isset($_GET['id'])) {
    $id_pesanan = intval($_GET['id']);

    // Pastikan pesanan milik user dan statusnya masih bisa dibatalkan
    $cek = mysqli_query($conn, "SELECT * FROM pesanan 
                                WHERE id_pesanan = $id_pesanan 
                                AND id_user = $id_user 
                                AND status = 'Menunggu Konfirmasi'");

    if (mysqli_num_rows($cek) > 0) {
        // Ubah status jadi Dibatalkan
        $sql = "UPDATE pesanan 
                SET status = 'Dibatalkan' 
                WHERE id_pesanan = $id_pesanan 
                AND id_user = $id_user";
        mysqli_query($conn, $sql);
    }
}

header("Location: pesanan.php");
exit;
?>
