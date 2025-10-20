<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($conn, "DELETE FROM keranjang WHERE id_keranjang=$id AND id_user=" . $_SESSION['id_user']);
}

header("Location: keranjang.php");
exit;
?>