<?php
session_start();
include('koneksi.php'); // pastikan path benar dan variabelnya $koneksi

if (!isset($koneksi) || !$koneksi) {
    die("Koneksi database gagal. Periksa file koneksi.php");
}

$err = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $err = 'Username dan password harus diisi.';
    } else {
        $sql = "SELECT id, name, username, password, role 
                FROM user_account 
                WHERE username = ? LIMIT 1";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($res)) {
            $hash = $row['password'];

            // --- cek apakah password hash atau plaintext ---
            if (password_verify($password, $hash) || $password === $hash) {
                // login sukses
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = $row['role'];

                header("Location: index.php");
                exit;
            } else {
                $err = 'Username atau password salah!';
            }
        } else {
            $err = 'Username atau password salah!';
        }

        mysqli_stmt_close($stmt);
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">

      <div class="card shadow">
        <div class="card-body p-4">

          <h4 class="text-center mb-4">Login</h4>

          <?php if (!empty($err)): ?>
            <div class="alert alert-danger text-center">
              <?= htmlspecialchars($err); ?>
            </div>
          <?php endif; ?>

          <form method="post" autocomplete="off">
            <div class="mb-3">
              <input type="text"
                     name="username"
                     class="form-control"
                     placeholder="Username"
                     required>
            </div>

            <div class="mb-3">
              <input type="password"
                     name="password"
                     class="form-control"
                     placeholder="Password"
                     required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
              Login
            </button>
          </form>

          <div class="text-center text-muted mt-3 small">
            © <?= date('Y'); ?> Sistem Produk
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>