<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE id_user=$id_user"));

$kategori_result = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : "";
$id_kategori = isset($_GET['id_kategori']) ? intval($_GET['id_kategori']) : 0;

$sql = "SELECT b.*, k.nama_kategori 
        FROM buku b 
        JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE 1=1";

if ($keyword != "") {
    $sql .= " AND (b.judul LIKE '%$keyword%' OR k.nama_kategori LIKE '%$keyword%')";
}

if ($id_kategori > 0) {
    $sql .= " AND b.id_kategori = $id_kategori";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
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
        <div class="row g-4">
            <div class="col-12">
                <h2>Daftar Buku</h2>

                <form method="GET" class="mb-3 d-flex">
                    <div class="input-group me-2">
                        <input id="searchBox" type="search" class="form-control" name="keyword"
                            placeholder="Cari judul..." value="<?= htmlspecialchars($keyword); ?>">
                        <button class="btn btn-outline-light" type="submit">Cari</button>
                    </div>

                    <div class="input-group">
                        <select name="id_kategori" class="form-select">
                            <option value="0">Semua Kategori</option>
                            <?php while ($kat = mysqli_fetch_assoc($kategori_result)): ?>
                                <option value="<?= $kat['id_kategori']; ?>" <?= $kat['id_kategori'] == $id_kategori ? 'selected' : ''; ?>>
                                    <?= $kat['nama_kategori']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button class="btn btn-outline-light" type="submit">Filter</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-dark table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Judul</th>
                                <th>Penerbit</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= $row['id_buku']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td><?= $row['penerbit']; ?></td>
                                        <td><?= $row['nama_kategori']; ?></td>
                                        <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <a href="buku_detail.php?id=<?= $row['id_buku']; ?>"
                                                class="btn btn-sm btn-outline-light">Detail</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada buku ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const searchBox = document.getElementById("searchBox");
        searchBox.addEventListener("input", function () {
            if (this.value === "") {
                window.location.href = "buku_list.php";
            }
        });
    </script>
</body>

</html>