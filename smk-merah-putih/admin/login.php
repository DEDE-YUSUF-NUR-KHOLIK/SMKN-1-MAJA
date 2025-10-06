<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $pass     = $_POST['password'] ?? '';

    // Query untuk cek admin berdasarkan username
    $q = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $q->bind_param("s", $username);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();

    // Validasi login
    if ($res && password_verify($pass, $res['password'])) {
        $_SESSION['admin'] = $res['nama_admin'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Login gagal! Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center vh-100 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-body">
            <h5 class="mb-3 text-center">🔐 Login Admin</h5>

            <!-- Alert Error -->
            <?php if (isset($error)): ?>
              <div class="alert alert-danger">
                <?= $error ?>
              </div>
            <?php endif; ?>

            <!-- Form Login -->
            <form method="post">
              <div class="mb-3">
                <input 
                  type="text" 
                  class="form-control" 
                  name="username" 
                  placeholder="Username" 
                  required>
              </div>
              <div class="mb-3">
                <input 
                  type="password" 
                  class="form-control" 
                  name="password" 
                  placeholder="Password" 
                  required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <!-- Link Beranda -->
            <div class="mt-3 text-center">
              <a href="../index.php">Beranda...</a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
