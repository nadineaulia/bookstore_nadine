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
  <style>
    body {
      background-color: #212529;
      color: #f8f9fa;
    }

    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #6c757d;
      padding-top: 20px;
    }

    .sidebar .nav-link {
      color: #f8f9fa;
      margin: 5px 0;
    }

    .sidebar .nav-link.active {
      background-color: #495057;
      border-radius: 5px;
    }

    .content {
      margin-left: 260px;
      padding: 20px;
    }

    .sidebar .navbar-brand {
      font-weight: 600;
      color: #f8f9fa;
      display: block;
      text-align: center;
      margin-bottom: 1rem;
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <a class="navbar-brand">Bukita Admin</a>
    <ul class="nav flex-column px-3">
      <li class="nav-item">
        <a class="nav-link active" href="dashboard.php">Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="chat_list.php">Chat List</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#kelolaMenu" role="button" aria-expanded="false"
          aria-controls="kelolaMenu">
          Kelola ▾
        </a>
        <div class="collapse" id="kelolaMenu">
          <ul class="nav flex-column ms-3">
            <li><a class="nav-link" href="user_list.php">Kelola User</a></li>
            <li><a class="nav-link" href="buku_list.php">Kelola Buku</a></li>
            <li><a class="nav-link" href="pesanan_list.php">Kelola Pesanan</a></li>
            <li><a class="nav-link" href="kategori.php">Kelola Kategori</a></li>
          </ul>
        </div>
      </li>
    </ul>
  </div>

  <div class="content">
    <div class="container-fluid">
      <h2>Selamat Datang, <?= $user['nama']; ?> 👋</h2>
      <p class="text-secondary">Kelola semua data di sistem Bukita melalui menu di sidebar.</p>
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
                onclick="return confirm('Yakin ingin logout?');">Logout</a>
            </div>
          </div>
        </div>

        <div class="col-md-8">
          <div class="card bg-dark text-light mb-4 border-secondary h-100">
            <div class="card-body">
              <h5 class="card-title">Tentang Bukita (Admin)</h5>
              <p class="card-text">
                Sebagai Admin Bukita, Anda memiliki peran penting dalam memastikan kelancaran operasional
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
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!-- button -->
 class="btn btn-outline-light"
 class="btn btn-danger" merah
 class="btn btn-success" ijo
 class="btn btn-primary" biru
 class="btn btn-info" biru muda
 class="btn btn-warning" oren

 <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-light" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <?= htmlspecialchars($user['nama']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="profile.php">Profil Saya</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Keluar</a></li>
                        </ul>
                    </li>