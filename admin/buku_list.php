<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$kategori_result = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : "";
$id_kategori = isset($_GET['id_kategori']) ? intval($_GET['id_kategori']) : 0;

$sql = "SELECT b.*, k.nama_kategori 
        FROM buku b 
        LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE 1=1";

if ($keyword != "") {
    $sql .= " AND (b.judul LIKE '%$keyword%' OR b.penulis LIKE '%$keyword%' OR k.nama_kategori LIKE '%$keyword%')";
}

if ($id_kategori > 0) {
    $sql .= " AND b.id_kategori = $id_kategori";
}

$sql .= " ORDER BY b.id_buku ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Buku</title>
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
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="chat_list.php">Chat List</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Kelola
                        </a>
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
            <h2>Kelola Buku</h2>
            <div>
                <a href="buku_tambah.php" class="btn btn-outline-light me-2">+ Tambah Buku</a>
                <a href="kategori.php" class="btn btn-outline-light">+ Kelola Kategori</a>
            </div>
        </div>

        <form method="GET" class="mb-3 d-flex">
            <div class="input-group me-2">
                <input id="searchBox" type="search" class="form-control" name="keyword"
                    placeholder="Cari judul/penulis..." value="<?= htmlspecialchars($keyword); ?>">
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
            <table class="table table-dark table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($result) > 0):
                        while ($row = mysqli_fetch_assoc($result)):
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td><?= htmlspecialchars($row['penulis']); ?></td>
                                <td><?= htmlspecialchars($row['penerbit']); ?></td>
                                <td><?= htmlspecialchars($row['tahun']); ?></td>
                                <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= $row['stok']; ?></td>
                                <td>
                                    <a href="buku_detail.php?id=<?= $row['id_buku']; ?>" class="btn btn-sm btn-outline-light">Detail</a>
                                    <a href="buku_hapus.php?id=<?= $row['id_buku']; ?>" class="btn btn-sm btn-outline-light"
                                        onclick="return confirm('Yakin ingin hapus buku ini?');">Hapus</a>
                                </td>
                            </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="9" class="text-center">Belum ada buku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
