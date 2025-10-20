<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id_buku = intval($_GET['id'] ?? 0);

$sql = "SELECT b.*, k.nama_kategori 
        FROM buku b
        JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE b.id_buku=$id_buku";
$buku = mysqli_fetch_assoc(mysqli_query($conn, $sql));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Buku #<?= $buku['id_buku']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand fw-semibold">BookStore</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="buku_list.php">Daftar Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="chat.php">Kirim Pesan</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Transaksi
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="keranjang.php">Keranjang</a></li>
                            <li><a class="dropdown-item" href="pesanan.php">Pesanan</a></li>
                            <li><a class="dropdown-item" href="pesanan_riwayat.php">Riwayat Transaksi</a></li>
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
                <form action="keranjang_tambah.php" method="POST" class="d-flex me-2">
                    <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                    <div class="input-group">
                        <input type="number" name="jumlah" class="form-control form-control-sm" value="1" min="1"
                            max="<?= $buku['stok']; ?>" style="max-width:80px">
                        <button type="submit" class="btn btn-outline-light">Tambah ke Keranjang</button>
                    </div>
                </form>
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