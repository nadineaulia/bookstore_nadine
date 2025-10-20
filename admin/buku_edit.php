<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'"));

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kategori = $_POST['id_kategori'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "UPDATE buku SET 
                id_kategori='$id_kategori',
                judul='$judul',
                penulis='$penulis',
                penerbit='$penerbit',
                tahun='$tahun',
                harga='$harga',
                stok='$stok',
                deskripsi='$deskripsi'
            WHERE id_buku='$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: buku_detail.php?id=$id");
        exit;
    } else {
        $error = "Gagal update buku: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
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
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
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
            <h2>Edit Buku</h2>
            <a href="buku_detail.php?id=<?= $id ?>" class="btn btn-outline-light">Kembali</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card bg-dark text-light border-secondary mb-3">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="id_kategori" required>
                            <option value="">--Pilih Kategori--</option>
                            <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
                                <option value="<?= $row['id_kategori']; ?>" <?= ($row['id_kategori'] == $buku['id_kategori']) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($row['nama_kategori']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul"
                            value="<?= htmlspecialchars($buku['judul']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" class="form-control" name="penulis"
                            value="<?= htmlspecialchars($buku['penulis']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit"
                            value="<?= htmlspecialchars($buku['penerbit']); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" class="form-control" name="tahun" value="<?= $buku['tahun']; ?>"
                                required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" class="form-control" name="harga" value="<?= $buku['harga']; ?>"
                                required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" value="<?= $buku['stok']; ?>"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi"
                            rows="4"><?= htmlspecialchars($buku['deskripsi']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-outline-light">Update Buku</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>