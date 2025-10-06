<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus data guru
if (isset($_GET['hapus'])) {
    $NIP = $_GET['hapus'];
    $conn->query("DELETE FROM guru WHERE NIP='$NIP'");
    header("Location: guru.php");
    exit;
}

// Tambah data guru
if (isset($_POST['tambah'])) {
    $NIP = $_POST['NIP'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $conn->query("INSERT INTO guru (NIP, nama, jabatan) VALUES ('$NIP', '$nama', '$jabatan')");
    header("Location: guru.php");
    exit;
}

// Edit data guru
if (isset($_POST['edit'])) {
    $NIP = $_POST['NIP'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $conn->query("UPDATE guru SET nama='$nama', jabatan='$jabatan' WHERE NIP='$NIP'");
    header("Location: guru.php");
    exit;
}

// Ambil data guru
$result = $conn->query("SELECT * FROM guru ORDER BY nama ASC");
$guruData = [];
while ($row = $result->fetch_assoc()) {
    $guruData[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: #ddd;
            text-decoration: none;
            display: block;
            padding: 10px;
        }
        .sidebar a:hover { background: #495057; color: #fff; }
        .content { padding: 20px; }
        .card { border-radius: 15px; }

        /* Search box + suggestion */
        .search-container { position: relative; max-width: 400px; }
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
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 content">
            <h2 class="mb-4">👨‍🏫 Data Guru</h2>

            <!-- Search -->
            <div class="search-container mb-3 d-flex">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari NIP, Nama, atau Jabatan...">
                <button id="searchBtn" class="btn btn-primary">Cari</button>
                <div id="suggestions" class="suggestions"></div>
            </div>

            <!-- Tombol Tambah -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Guru</button>

            <!-- Tabel Data Guru -->
            <div class="card shadow-sm p-3">
              <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle" id="guruTable">
                  <thead class="table-dark text-center">
                    <tr>
                      <th>NIP</th>
                      <th>Nama</th>
                      <th>Jabatan</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($guruData as $row): ?>
                    <tr>
                      <td><?= $row['NIP'] ?></td>
                      <td><?= $row['nama'] ?></td>
                      <td><?= $row['jabatan'] ?></td>
                      <td class="text-center">
                        <!-- Tombol Edit -->
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['NIP'] ?>">✏️ Edit</button>
                        <!-- Tombol Hapus -->
                        <a href="guru.php?hapus=<?= $row['NIP'] ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">🗑️ Hapus</a>
                      </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editModal<?= $row['NIP'] ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form method="post">
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Guru</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="NIP" value="<?= $row['NIP'] ?>">
                              <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                              </div>
                              <div class="mb-3">
                                <label>Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" value="<?= $row['jabatan'] ?>" required>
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
          <h5 class="modal-title">Tambah Guru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="NIP" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required>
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
  const data = <?php echo json_encode($guruData); ?>;
  const input = document.getElementById("searchInput");
  const btn = document.getElementById("searchBtn");
  const suggestions = document.getElementById("suggestions");
  const table = document.getElementById("guruTable").getElementsByTagName("tbody")[0];
  let activeIndex = -1;

  // Menampilkan suggestion saat ketik
  input.addEventListener("input", function() {
    const val = this.value.toLowerCase();
    suggestions.innerHTML = "";
    if (!val) { suggestions.style.display = "none"; return; }
    const matches = data.filter(row =>
      row.NIP.toLowerCase().includes(val) ||
      row.nama.toLowerCase().includes(val) ||
      row.jabatan.toLowerCase().includes(val)
    );
    if (matches.length) {
      matches.forEach(m => {
        const div = document.createElement("div");
        div.textContent = `${m.NIP} - ${m.nama} - ${m.jabatan}`;
        div.onclick = () => { searchTable(m.NIP, m.nama, m.jabatan); };
        suggestions.appendChild(div);
      });
      suggestions.style.display = "block";
    } else {
      suggestions.style.display = "none";
    }
    activeIndex = -1;
  });

  // Navigasi suggestion dengan panah keyboard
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

  // Tombol search ditekan
  btn.addEventListener("click", () => {
    const val = input.value.toLowerCase();
    if (!val) return;
    searchTable(val, val, val);
  });

  function searchTable(nip, nama, jabatan) {
    Array.from(table.rows).forEach(row => {
      row.classList.remove("highlight");
      if (
        row.cells[0].textContent.toLowerCase().includes(nip.toLowerCase()) ||
        row.cells[1].textContent.toLowerCase().includes(nama.toLowerCase()) ||
        row.cells[2].textContent.toLowerCase().includes(jabatan.toLowerCase())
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
