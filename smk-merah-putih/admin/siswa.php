<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus siswa
if (isset($_GET['hapus'])) {
    $NIS = $_GET['hapus'];
    $conn->query("DELETE FROM siswa WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

// Tambah siswa
if (isset($_POST['tambah'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("INSERT INTO siswa (NIS, nama, kelas) VALUES ('$NIS','$nama','$kelas')");
    header("Location: siswa.php");
    exit;
}
// Edit siswa
if (isset($_POST['edit'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

$result = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
  <div class="row"><?php

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus siswa
if (isset($_GET['hapus'])) {
    $NIS = $_GET['hapus'];
    $conn->query("DELETE FROM siswa WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

// Tambah siswa
if (isset($_POST['tambah'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("INSERT INTO siswa (NIS, nama, kelas) VALUES ('$NIS','$nama','$kelas')");
    header("Location: siswa.php");
    exit;
}

// Edit siswa
if (isset($_POST['edit'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

$result = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
$siswaData = [];
while ($row = $result->fetch_assoc()) {
    $siswaData[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .search-container { position: relative; max-width: 400px; margin-bottom: 15px; }
        #searchInput { border-radius: 25px 0 0 25px; }
        #searchBtn { border-radius: 0 25px 25px 0; }
        .suggestions {
            position: absolute;
            top: 100%;
            left: 0; right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 0 0 10px 10px;
            z-index: 1000;
            max-height: 200px;
            overflow-y: auto;
            display: none;
        }
        .suggestions div {
            padding: 8px 12px;
            cursor: pointer;
        }
        .suggestions div:hover, .suggestions .active {
            background: #007bff;
            color: white;
        }
        .highlight { background-color: yellow; font-weight: bold; }
    </style>
</head>
<body class="bg-light">
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    
    <!-- Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
        <h2>🎓 Data Siswa</h2>

        <!-- Search -->
        <div class="search-container d-flex">
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari NIS, Nama, atau Kelas...">
            <button id="searchBtn" class="btn btn-primary">Cari</button>
            <div id="suggestions" class="suggestions"></div>
        </div>

        <button class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
          + Tambah Siswa
        </button>
        <div class="card shadow-sm p-3">
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="siswaTable">
              <thead class="table-dark text-center">
                <tr>
                  <th>NIS</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($siswaData as $row): ?>
                <tr>
                  <td><?= $row['NIS'] ?></td>
                  <td><?= $row['nama'] ?></td>
                  <td><?= $row['kelas'] ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['NIS'] ?>">✏️ Edit</button>
                    <a href="siswa.php?hapus=<?= $row['NIS'] ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">🗑️ Hapus</a>
                  </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?= $row['NIS'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Siswa</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="NIS" value="<?= $row['NIS'] ?>">
                                    <div class="mb-3">
                                        <label>Nama</label>
                                        <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Kelas</label>
                                        <input type="text" name="kelas" class="form-control" value="<?= $row['kelas'] ?>" required>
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
                <?php endforeach; ?>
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
          <h5 class="modal-title">Tambah Siswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label>NIS</label>
            <input type="text" name="NIS" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="kelas" class="form-control" required>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const data = <?php echo json_encode($siswaData); ?>;
  const input = document.getElementById("searchInput");
  const btn = document.getElementById("searchBtn");
  const suggestions = document.getElementById("suggestions");
  const table = document.getElementById("siswaTable").getElementsByTagName("tbody")[0];
  let activeIndex = -1;

  input.addEventListener("input", function() {
    const val = this.value.toLowerCase();
    suggestions.innerHTML = "";
    if (!val) { suggestions.style.display = "none"; return; }
    const matches = data.filter(row =>
      row.NIS.toLowerCase().includes(val) ||
      row.nama.toLowerCase().includes(val) ||
      row.kelas.toLowerCase().includes(val)
    );
    if (matches.length) {
      matches.forEach(m => {
        const div = document.createElement("div");
        div.textContent = `${m.NIS} - ${m.nama} - ${m.kelas}`;
        div.onclick = () => { searchTable(m.NIS, m.nama, m.kelas); };
        suggestions.appendChild(div);
      });
      suggestions.style.display = "block";
    } else {
      suggestions.style.display = "none";
    }
    activeIndex = -1;
  });

  input.addEventListener("keydown", function(e) {
    let items = suggestions.querySelectorAll("div");
    if (e.key === "ArrowDown") {
      activeIndex = (activeIndex + 1) % items.length;
      setActive(items);
    } else if (e.key === "ArrowUp") {
      activeIndex = (activeIndex - 1 + items.length) % items.length;
      setActive(items);
    } else if (e.key === "Enter" && activeIndex > -1) {
      e.preventDefault();
      items[activeIndex].click();
    }
  });

  function setActive(items) {
    items.forEach(el => el.classList.remove("active"));
    if (items[activeIndex]) items[activeIndex].classList.add("active");
  }

  btn.addEventListener("click", () => {
    const val = input.value.toLowerCase();
    if (!val) return;
    searchTable(val, val, val);
  });

  function searchTable(nis, nama, kelas) {
    Array.from(table.rows).forEach(row => {
      row.classList.remove("highlight");
      if (
        row.cells[0].textContent.toLowerCase().includes(nis.toLowerCase()) ||
        row.cells[1].textContent.toLowerCase().includes(nama.toLowerCase()) ||
        row.cells[2].textContent.toLowerCase().includes(kelas.toLowerCase())
      ) {
        row.scrollIntoView({ behavior: "smooth", block: "center" });
        row.classList.add("highlight");
      }
    });
    input.value = "";
    suggestions.style.display = "none";
  }
</script>
</body>
</html>
