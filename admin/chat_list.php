<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id_admin = $_SESSION['id_user'];
$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM user WHERE id_user='$id_admin'"));
if ($cek['role'] != 'admin') {
    die("Akses ditolak!");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Chat User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <li class="nav-item"><a class="nav-link active" href="chat_list.php">Chat List</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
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
    <h2>Daftar Chat User</h2>
    <div class="table-responsive">
        <table class="table table-striped table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama User</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT DISTINCT u.id_user, u.nama 
                                          FROM chat c
                                          JOIN user u ON (c.pengirim_id = u.id_user OR c.penerima_id = u.id_user)
                                          WHERE (c.penerima_id='$id_admin' OR c.pengirim_id='$id_admin')
                                            AND u.role='user'");
                if (mysqli_num_rows($q) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($q)) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td>".htmlspecialchars($row['nama'])."</td>
                                <td>
                                    <a href='chat_detail.php?id_user={$row['id_user']}' class='btn btn-sm btn-outline-light'>
                                        Lihat Chat
                                    </a>
                                </td>
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center text-light'>Belum ada user yang mengirim chat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-outline-light">Kembali</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</body>

</html>