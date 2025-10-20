<?php
include "../koneksi.php";
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' OR username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email atau Username sudah terdaftar, silakan login.";
    } else {
        $sql = "INSERT INTO user (nama, username, email, password) 
                VALUES ('$nama', '$username', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            $success = "Registrasi berhasil! Silakan <a href='../index.php'>login</a>.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body,
        html {
            height: 100%;
        }

        .register-container {
            height: 100%;
        }

        .register-card {
            box-shadow: rgba(0, 0, 0, 0.2) 0px 10px 30px;
            border-radius: 12px;
        }

        .register-links {
            text-align: center;
            margin-top: 15px;
        }

        .register-links a {
            color: #0d6efd;
            text-decoration: none;
            margin: 0 5px;
        }

        .register-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="bg-dark">

    <div class="container register-container d-flex justify-content-center align-items-center">
        <div class="card bg-white register-card w-100" style="max-width:400px;">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Registrasi BookStore</h3>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success" role="alert">
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Daftar</button>
                </form>

                <div class="register-links">
                    <a href="../index.php">Sudah punya akun? Login</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>