<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_user FROM user WHERE role='admin' LIMIT 1"));
$id_admin = $admin['id_user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    $sql = "INSERT INTO chat (pengirim_id, penerima_id, pesan)
            VALUES ('$id_user', '$id_admin', '$pesan')";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Chat dengan Admin</title>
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
                        <a class="nav-link" href="buku_list.php">Daftar Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="chat.php">Kirim Pesan</a>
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
        <h2 class="text-light mb-3">Kirim Pesan</h2>
        <p class="text-secondary">
            Harap menggunakan bahasa yang bijak ketika mengirim pesan!
        </p>
        <hr>

        <h3 class="mb-3">Riwayat Chat</h3>
        <div class="bg-dark text-light border border-secondary rounded p-3" style="height: 400px; overflow-y: scroll;">
            <?php
            $q = mysqli_query($conn, "SELECT c.*, u.nama FROM chat c 
                                  JOIN user u ON c.pengirim_id=u.id_user
                                  WHERE (c.pengirim_id='$id_user' AND c.penerima_id='$id_admin') 
                                     OR (c.pengirim_id='$id_admin' AND c.penerima_id='$id_user')
                                  ORDER BY waktu ASC");
            while ($row = mysqli_fetch_assoc($q)) {
                echo "<p><b>{$row['nama']}:</b> {$row['pesan']}<br><small class='text-secondary'>{$row['waktu']}</small></p>";
            }
            ?>
        </div>
        <form method="POST">
            <div class="mt-3 mb-3">
                <textarea name="pesan" class="form-control" rows="3" placeholder="Tulis pesan..." required></textarea>
            </div>
            <button type="submit" class="btn btn-outline-light mb-4">Kirim</button>
            <a href="dashboard.php" class="btn btn-outline-light mb-4">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>