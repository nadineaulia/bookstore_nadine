<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

$id_admin = $_SESSION['id_user'];
$id_user = $_GET['id_user'] ?? 0;

$nama_user = "";
if ($id_user) {
  $res = mysqli_query($conn, "SELECT nama FROM user WHERE id_user='$id_user' LIMIT 1");
  if ($row = mysqli_fetch_assoc($res)) {
    $nama_user = $row['nama'];
  }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
  $sql = "INSERT INTO chat (pengirim_id, penerima_id, pesan)
            VALUES ('$id_admin', '$id_user', '$pesan')";
  mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Chat dengan <?= htmlspecialchars($nama_user) ?></title>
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
          <li class="nav-item"><a class="nav-link active" href="chat_list.php">Chat List</a></li>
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
    <h2 class="text-light mb-3">Chat dengan <?= htmlspecialchars($nama_user) ?></h2>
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
        echo "<p><b>" . htmlspecialchars($row['nama']) . ":</b> " . htmlspecialchars($row['pesan']) .
          "<br><small class='text-secondary'>{$row['waktu']}</small></p>";
      }
      ?>
    </div>

    <form method="POST" class="mt-3">
      <div class="mb-3">
        <textarea name="pesan" class="form-control" rows="3" placeholder="Tulis balasan..." required></textarea>
      </div>
      <button type="submit" class="btn btn-outline-light mb-4">Kirim</button>
      <a href="dashboard.php" class="btn btn-outline-light mb-4">Kembali</a>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>