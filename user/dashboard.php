<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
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
    <title>Dashboard User</title>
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
                        <a class="nav-link active" aria-current="page" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buku_list.php">Daftar Buku</a>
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="text-light">Selamat Datang, <?= $user['nama']; ?> 👋</h2>
        <p class="text-secondary">
            Mulai jelajahi buku-buku terbaru dan terlaris kami. Klik "Daftar Buku" di menu untuk menemukan koleksi
            terbaik!
        </p>

        <hr class="border-light">

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-dark text-light mb-4 border-secondary h-100">
                    <h5 class="card-header bg-secondary text-light">Profile Saya</h5>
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
                        <h5 class="card-title">Tentang BookStore</h5>
                        <p class="card-text">
                            BookStore adalah toko buku online yang menyediakan berbagai macam buku dari berbagai genre,
                            mulai dari fiksi, non-fiksi, hingga buku pendidikan. Kami hadir untuk memudahkan Anda
                            menemukan buku favorit dengan harga terjangkau dan layanan pengiriman cepat.
                        </p>
                        <p class="card-text">
                            Jelajahi koleksi terbaru kami dan temukan buku yang sesuai minat Anda. Dengan BookStore,
                            pengalaman belanja buku online menjadi lebih mudah dan menyenangkan!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>