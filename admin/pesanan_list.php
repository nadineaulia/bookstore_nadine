<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
  header("Location: dashboard.php");
  exit;
}

$sql = "SELECT p.id_pesanan, u.nama, p.tanggal, p.total_harga, p.status, p.metode_pembayaran
        FROM pesanan p
        JOIN user u ON p.id_user = u.id_user
        ORDER BY p.id_pesanan DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola Pesanan</title>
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
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
    <h2 class="mb-3">Daftar Pesanan User</h2>
    <div class="table-responsive">
      <table class="table table-dark table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>ID Pesanan</th>
            <th>Nama User</th>
            <th>Tanggal</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Metode Pembayaran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id_pesanan']; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= $row['tanggal']; ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
                <td><?= htmlspecialchars($row['metode_pembayaran']); ?></td>
                <td>
                  <a href="pesanan_detail.php?id=<?= $row['id_pesanan']; ?>" class="btn btn-sm btn-outline-light">Detail</a>
                  <a href="pesanan_update.php?id=<?= $row['id_pesanan']; ?>" class="btn btn-sm btn-outline-light">Update
                    Status</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center">Belum ada pesanan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>