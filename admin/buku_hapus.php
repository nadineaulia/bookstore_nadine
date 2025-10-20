<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id_buku = intval($_GET['id'] ?? 0);

if ($id_buku > 0) {
    mysqli_query($conn, "DELETE FROM keranjang WHERE id_buku = $id_buku");
    mysqli_query($conn, "DELETE FROM detail_pesanan WHERE id_buku = $id_buku");

    $sql = "DELETE FROM buku WHERE id_buku = $id_buku";
    if (mysqli_query($conn, $sql)) {
        header("Location: buku_list.php?msg=hapus_sukses");
        exit;
    } else {
        echo "Gagal hapus buku: " . mysqli_error($conn);
    }
} else {
    header("Location: buku_list.php?msg=id_tidak_valid");
    exit;
}
?>