<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE id_user=$id_user"));

$sql = "SELECT k.id_keranjang, b.judul, b.harga, k.jumlah, (b.harga * k.jumlah) as subtotal
        FROM keranjang k
        JOIN buku b ON k.id_buku = b.id_buku
        WHERE k.id_user = $id_user";
$result = mysqli_query($conn, $sql);

$total = 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .alert-custom-success {
            background-color: #212529;
            color: #d1e7dd;
            border: 1px solid #198754;
        }
    </style>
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
                        <a class="nav-link" href="chat.php">Kirim Pesan</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Transaksi
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item active" href="keranjang.php">Keranjang</a></li>
                            <li><a class="dropdown-item" href="pesanan.php">Pesanan</a></li>
                            <li><a class="dropdown-item" href="pesanan_riwayat.php">Riwayat Transaksi</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Keranjang Belanja</h2>
        <?php if (isset($_GET['status']) && $_GET['status'] == "success"): ?>
            <div class="alert alert-custom-success" role="alert">
                Buku berhasil ditambahkan ke keranjang.
            </div>
        <?php endif; ?>

        <form action="checkout.php" method="POST">
            <div class="table-responsive">
                <table class="table table-striped table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Judul</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>
                                        <input class="form-check-input item-checkbox" type="checkbox" name="id_keranjang[]"
                                            value="<?= $row['id_keranjang']; ?>" data-subtotal="<?= $row['subtotal']; ?>">
                                    </td>
                                    <td><?= htmlspecialchars($row['judul']); ?></td>
                                    <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td><?= $row['jumlah']; ?></td>
                                    <td>Rp<?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
                                    <td>
                                        <a href="keranjang_hapus.php?id=<?= $row['id_keranjang']; ?>"
                                            class="btn btn-sm btn-outline-light"
                                            onclick="return confirm('Hapus buku dari keranjang?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Keranjang kosong.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <h5>Total: <span id="total-harga">Rp0</span></h5>
                <button id="checkout-btn" type="submit" class="btn btn-outline-light" disabled>Checkout</button>
            <?php endif; ?>
        </form>

        <script>
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const totalHarga = document.getElementById('total-harga');
            const checkoutBtn = document.getElementById('checkout-btn');
            function updateTotal() {
                let total = 0;
                let adaDipilih = false;
                checkboxes.forEach(cb => {
                    if (cb.checked) {
                        total += parseInt(cb.dataset.subtotal);
                        adaDipilih = true;
                    }
                });
                totalHarga.textContent = "Rp" + total.toLocaleString("id-ID");
                checkoutBtn.disabled = !adaDipilih;
            }
            checkboxes.forEach(cb => cb.addEventListener('change', updateTotal));
        </script>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>