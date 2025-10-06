<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus admin
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $stmt = $conn->prepare("DELETE FROM admin WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit;
}

// Tambah admin
if (isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $nama = $_POST['nama_admin'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin (username, password, nama_admin) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $nama);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit;
}

// Edit admin (tanpa ubah password)
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $nama = $_POST['nama_admin'];

    $stmt = $conn->prepare("UPDATE admin SET username = ?, nama_admin = ? WHERE id = ?");
    $stmt->bind_param("ssi", $username, $nama, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit;
}

// Ambil data admin
$result = $conn->query("SELECT * FROM admin ORDER BY nama_admin ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Admin - SMK Merah Putih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
            <h2>👤 Data Admin</h2>

            <!-- Tombol Tambah Admin -->
            <button class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
                + Tambah Admin
            </button>

            <div class="card shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Nama Admin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['nama_admin']) ?></td>
                                <td class="text-center">
                                    <!-- Tombol Edit -->
                                    <button 
                                        class="btn btn-sm btn-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal<?= $row['id'] ?>">
                                        ✏️ Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <a href="admin.php?hapus=<?= $row['id'] ?>" 
                                       onclick="return confirm('Yakin hapus admin ini?')" 
                                       class="btn btn-sm btn-danger">🗑️ Hapus</a>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="post">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Admin</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <div class="mb-3">
                                                    <label>Username</label>
                                                    <input type="text" name="username" class="form-control" 
                                                        value="<?= htmlspecialchars($row['username']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Nama Admin</label>
                                                    <input type="text" name="nama_admin" class="form-control" 
                                                        value="<?= htmlspecialchars($row['nama_admin']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Admin</label>
                        <input type="text" name="nama_admin" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
