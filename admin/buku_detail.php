<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id_buku = intval($_GET['id'] ?? 0);

$sql = "SELECT b.*, k.nama_kategori 
        FROM buku b
        LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE b.id_buku=$id_buku";
$buku = mysqli_fetch_assoc(mysqli_query($conn, $sql));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Buku #<?= $buku['id_buku']; ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand fw-semibold">BookStore Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="chat_list.php">Chat List</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Kelola</a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="user_list.php">Kelola User</a></li>
                            <li><a class="dropdown-item active" href="buku_list.php">Kelola Buku</a></li>
                            <li><a class="dropdown-item" href="pesanan_list.php">Kelola Pesanan</a></li>
                            <li><a class="dropdown-item" href="kategori.php">Kelola Kategori</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Detail Buku #<?= $buku['id_buku']; ?></h2>
            <div class="d-flex">
                <a href="buku_edit.php?id=<?= $buku['id_buku']; ?>" class="btn btn-outline-light me-2">Edit Buku</a>
                <a href="buku_list.php" class="btn btn-outline-light">Kembali</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-striped table-hover align-middle">
                <tbody>
                    <tr>
                        <th>ID Buku</th>
                        <td><?= $buku['id_buku']; ?></td>
                    </tr>
                    <tr>
                        <th>Judul</th>
                        <td><?= htmlspecialchars($buku['judul']); ?></td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td><?= htmlspecialchars($buku['penulis']); ?></td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td><?= htmlspecialchars($buku['penerbit']); ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><?= htmlspecialchars($buku['nama_kategori']); ?></td>
                    </tr>
                    <tr>
                        <th>Tahun</th>
                        <td><?= $buku['tahun']; ?></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td><?= $buku['stok']; ?></td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td>Rp <?= number_format($buku['harga'], 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td><?= nl2br(htmlspecialchars($buku['deskripsi'])); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>