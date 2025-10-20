<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}
$id_user = $_SESSION['id_user'];

$items = [];
$total = 0;
$error = "";

if (isset($_POST['id_keranjang'])) {
    $id_keranjang = $_POST['id_keranjang'];
    $ids = implode(",", array_map('intval', $id_keranjang));

    $sql = "SELECT k.id_keranjang, k.id_buku, b.judul, b.harga, k.jumlah, (b.harga*k.jumlah) AS subtotal
            FROM keranjang k
            JOIN buku b ON k.id_buku = b.id_buku
            WHERE k.id_user = '$id_user' AND k.id_keranjang IN ($ids)";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
        $total += $row['subtotal'];
    }
} else {
    header("Location: keranjang.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['checkout'])) {
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $metode = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);
    $tanggal = date("Y-m-d H:i:s");

    foreach ($items as $item) {
        $cekStok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku={$item['id_buku']}"));
        if ($cekStok['stok'] < $item['jumlah']) {
            $error = "Stok buku <b>{$item['judul']}</b> tidak cukup (tersisa {$cekStok['stok']})";
            break;
        }
    }

    $buktiName = "";
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $ext = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
        $buktiName = "bukti_" . time() . "." . $ext;
        move_uploaded_file($_FILES['bukti']['tmp_name'], "../uploads/" . $buktiName);
    }

    if (empty($error)) {
        $sql_pesanan = "INSERT INTO pesanan (id_user, tanggal, total_harga, alamat, metode_pembayaran, bukti_pembayaran, status)
                         VALUES ('$id_user', '$tanggal', '$total', '$alamat', '$metode', '$buktiName', 'Menunggu Konfirmasi')";
        if (mysqli_query($conn, $sql_pesanan)) {
            $id_pesanan = mysqli_insert_id($conn);
            foreach ($items as $item) {
                $sql_detail = "INSERT INTO detail_pesanan (id_pesanan, id_buku, judul, jumlah, harga)
                               VALUES ('$id_pesanan', '{$item['id_buku']}', '{$item['judul']}', '{$item['jumlah']}', '{$item['harga']}')";
                mysqli_query($conn, $sql_detail);
                mysqli_query($conn, "UPDATE buku SET stok = stok - {$item['jumlah']} WHERE id_buku = {$item['id_buku']}");
            }

            mysqli_query($conn, "DELETE FROM keranjang WHERE id_user='$id_user' AND id_keranjang IN ($ids)");
            header("Location: pesanan.php?id_pesanan=$id_pesanan");
            exit;
        } else {
            $error = "Checkout gagal: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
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
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="buku_list.php">Daftar Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="chat.php">Kirim Pesan</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Transaksi</a>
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

    <div class="container my-4">
        <h2>Checkout</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="table-responsive mb-3">
                <table class="table table-striped table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['judul']) ?></td>
                                <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td><?= $item['jumlah'] ?></td>
                                <td>Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                            <input type="hidden" name="id_keranjang[]" value="<?= $item['id_keranjang'] ?>">
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="3" class="text-end"><b>Total</b></td>
                            <td><b>Rp<?= number_format($total, 0, ',', '.') ?></b></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Pengiriman:</label>
                <textarea class="form-control" name="alamat" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Metode Pembayaran:</label>
                <select class="form-select" name="metode_pembayaran" id="metode_pembayaran" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="E-Wallet">E-Wallet (OVO/Dana/Gopay)</option>
                </select>
            </div>

            <div id="infoPembayaran" class="mb-3" style="display:none;">
                <div id="rekeningAdmin" style="display:none;">
                    <label class="form-label">Nomor Rekening Admin:</label>
                    <input type="text" class="form-control" value="1234567890 (BCA a/n BookStore)" readonly>
                </div>

                <div id="ewalletAdmin" style="display:none;">
                    <label class="form-label">Nomor E-Wallet Admin:</label>
                    <input type="text" class="form-control" value="081234567890 (OVO/Dana/Gopay)" readonly>
                </div>

                <div class="mt-3">
                    <label class="form-label">Upload Bukti Pembayaran:</label>
                    <input type="file" class="form-control" name="bukti" accept="image/*" required>
                </div>
            </div>

            <button type="submit" name="checkout" class="btn btn-outline-light w-100 mb-3">Checkout</button>
            <a href="keranjang.php" class="btn btn-outline-light w-100">Kembali ke Keranjang</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("metode_pembayaran").addEventListener("change", function () {
            let metode = this.value;
            let infoBox = document.getElementById("infoPembayaran");
            let rekAdmin = document.getElementById("rekeningAdmin");
            let ewalletAdmin = document.getElementById("ewalletAdmin");

            if (metode === "Transfer Bank") {
                infoBox.style.display = "block";
                rekAdmin.style.display = "block";
                ewalletAdmin.style.display = "none";
            } else if (metode === "E-Wallet") {
                infoBox.style.display = "block";
                rekAdmin.style.display = "none";
                ewalletAdmin.style.display = "block";
            } else {
                infoBox.style.display = "none";
                rekAdmin.style.display = "none";
                ewalletAdmin.style.display = "none";
            }
        });
    </script>
</body>

</html>