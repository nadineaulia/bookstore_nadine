<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

$id_user = $_SESSION['id_user'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE id_user=$id_user"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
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
            <a class="nav-link active" href="dashboard.php">Dashboard</a>
          </li>
          <li class="nav-item"><a class="nav-link" href="chat_list.php">Chat List</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Kelola
            </a>
            <ul class="dropdown-menu dropdown-menu-dark">
              <li><a class="dropdown-item" href="user_list.php">Kelola User</a></li>
              <li><a class="dropdown-item" href="buku_list.php">Kelola Buku</a></li>
              <li><a class="dropdown-item" href="pesanan_list.php">Kelola Pesanan</a></li>
              <li><a class="dropdown-item" href="kategori.php">Kelola Kategori</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container mt-4">
    <h2 class="text-light">Selamat Datang, <?= $user['nama']; ?> 👋</h2>
    <p class="text-secondary">Kelola semua data di sistem BookStore melalui menu di navigasi bar.</p>
    <hr class="border-light">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card bg-dark text-light border-secondary h-100">
          <h5 class="card-header bg-secondary text-light">Profil Admin</h5>
          <div class="card-body">
            <h5 class="card-title"><?= $user['nama']; ?></h5>
            <p class="card-text">
              <strong>Username:</strong> <?= $user['username']; ?><br>
              <strong>Email:</strong> <?= $user['email']; ?><br>
              <strong>Role:</strong> <?= ucfirst($user['role']); ?>
            </p>
            <a href="profile.php" class="btn btn-outline-light">Profil Saya</a>
            <a href="../logout.php" class="btn btn-outline-light"
              onclick="return confirm('Yakin ingin logout?');">Logout
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card bg-dark text-light mb-4 border-secondary h-100">
          <div class="card-body">
            <h5 class="card-title">Tentang BookStore (Admin)</h5>
            <p class="card-text">
              Sebagai Admin BookStore, Anda memiliki peran penting dalam memastikan kelancaran operasional
              toko buku online. Admin bertanggung jawab untuk mengelola data pengguna, produk buku,
              pesanan, serta komunikasi dengan pelanggan.
            </p>
            <p class="card-text">
              Dengan sistem ini, admin dapat dengan mudah melakukan pemantauan, melakukan pembaruan data,
              dan memastikan layanan berjalan dengan optimal untuk memberikan pengalaman terbaik bagi
              pelanggan.
            </p>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>