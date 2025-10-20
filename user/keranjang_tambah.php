<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_buku = intval($_POST['id_buku'] ?? 0);
$jumlah = intval($_POST['jumlah'] ?? 1);

// Ambil stok buku
$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku=$id_buku"));

if ($buku && $buku['stok'] >= $jumlah) {
    // Cek apakah buku sudah ada di keranjang
    $cek = mysqli_query($conn, "SELECT * FROM keranjang WHERE id_user=$id_user AND id_buku=$id_buku");
    if (mysqli_num_rows($cek) > 0) {
        // Update jumlah
        mysqli_query($conn, "UPDATE keranjang 
                             SET jumlah = jumlah + $jumlah 
                             WHERE id_user=$id_user AND id_buku=$id_buku");
    } else {
        // Insert baru
        mysqli_query($conn, "INSERT INTO keranjang (id_user, id_buku, jumlah) 
                             VALUES ($id_user, $id_buku, $jumlah)");
    }

    header("Location: keranjang.php?success=1");
    exit;
} else {
    // Stok tidak cukup
    header("Location: buku_detail.php?id=$id_buku&error=stok");
    exit;
}
