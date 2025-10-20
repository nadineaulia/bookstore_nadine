<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id_pesanan = intval($_GET['id'] ?? 0);

$sql = "SELECT p.*, u.nama 
        FROM pesanan p 
        JOIN user u ON p.id_user = u.id_user 
        WHERE id_pesanan=$id_pesanan";
$pesanan = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$sql_detail = "SELECT d.jumlah, d.harga, b.judul 
               FROM detail_pesanan d 
               JOIN buku b ON d.id_buku = b.id_buku 
               WHERE d.id_pesanan=$id_pesanan";
$detail = mysqli_query($conn, $sql_detail);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #<?= $pesanan['id_pesanan']; ?></title>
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
                            <li><a class="dropdown-item" href="buku_list.php">Kelola Buku</a></li>
                            <li><a class="dropdown-item active" href="pesanan_list.php">Kelola Pesanan</a></li>
                            <li><a class="dropdown-item" href="kategori.php">Kelola Kategori</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Detail Pesanan #<?= $pesanan['id_pesanan']; ?></h2>
            <a href="pesanan_list.php" class="btn btn-outline-light">Kembali ke Daftar Pesanan</a>
        </div>

        <div class="card bg-dark text-light mb-4 border-secondary">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Nama User:</strong> <?= htmlspecialchars($pesanan['nama']); ?></div>
                    <div class="col-md-4"><strong>Tanggal:</strong> <?= $pesanan['tanggal']; ?></div>
                    <div class="col-md-4"><strong>Status:</strong> <?= htmlspecialchars($pesanan['status']); ?></div>
                </div>
                <div class="row">
                    <div class="col-md-4"><strong>Metode Pembayaran:</strong>
                        <?= htmlspecialchars($pesanan['metode_pembayaran']); ?></div>
                    <div class="col-md-4"><strong>Total Harga:</strong> Rp
                        <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $total = 0;
                    if (mysqli_num_rows($detail) > 0):
                        while ($row = mysqli_fetch_assoc($detail)):
                            $subtotal = $row['harga'] * $row['jumlah'];
                            $total += $subtotal;
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= $row['jumlah']; ?></td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                            </tr>
                            <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada detail buku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th>Rp <?= number_format($total, 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="card bg-dark text-light mb-4 border-secondary">
            <div class="card-header">
                <strong>Bukti Pembayaran</strong>
            </div>
            <div class="card-body text-center">
                <?php if (!empty($pesanan['bukti_pembayaran'])): ?>
                    <a href="../uploads/<?= $pesanan['bukti_pembayaran']; ?>" target="_blank">
                        <img src="../uploads/<?= $pesanan['bukti_pembayaran']; ?>" alt="Bukti Pembayaran"
                            class="img-fluid rounded shadow" style="max-height:300px;">
                    </a>
                    <p class="mt-2"><em>Klik gambar untuk memperbesar</em></p>
                <?php else: ?>
                    <span class="text-danger">Belum ada bukti pembayaran.</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>