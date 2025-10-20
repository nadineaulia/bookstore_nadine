<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

$id_pesanan = intval($_GET['id'] ?? 0);

$pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan=$id_pesanan"));

if (!$pesanan) {
  die("Pesanan tidak ditemukan!");
}

if ($pesanan['status'] === "Dibatalkan") {
  $error = "Pesanan ini telah dibatalkan oleh user dan tidak dapat diubah.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $pesanan['status'] !== "Dibatalkan") {
  $status = mysqli_real_escape_string($conn, $_POST['status']);
  $sql = "UPDATE pesanan SET status='$status' WHERE id_pesanan=$id_pesanan";
  if (mysqli_query($conn, $sql)) {
    header("Location: pesanan_list.php");
    exit;
  } else {
    $error = "Gagal update status: " . mysqli_error($conn);
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Update Status Pesanan #<?= $pesanan['id_pesanan']; ?></title>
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
    <h2>Update Status Pesanan #<?= $pesanan['id_pesanan']; ?></h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
      <div class="mb-3">
        <label for="status" class="form-label">Status Pesanan:</label>
        <select name="status" id="status" class="form-select" required>
          <option value="Pending" <?= ($pesanan['status'] == "Pending" ? "selected" : "") ?>>Menunggu Konfirmasi</option>
          <option value="Diproses" <?= ($pesanan['status'] == "Diproses" ? "selected" : "") ?>>Diproses</option>
          <option value="Selesai" <?= ($pesanan['status'] == "Selesai" ? "selected" : "") ?>>Selesai</option>
          <option value="Dibatalkan" <?= ($pesanan['status'] == "Dibatalkan" ? "selected" : "") ?>>Dibatalkan</option>
        </select>
      </div>

      <button type="submit" class="btn btn-outline-light">Simpan</button>
      <a href="pesanan_list.php" class="btn btn-outline-light">Kembali</a>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>