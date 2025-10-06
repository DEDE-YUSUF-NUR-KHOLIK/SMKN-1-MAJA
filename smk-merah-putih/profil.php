<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<?php
// koneksi database
require 'db.php';

// ambil data guru
$guru = $conn->query("SELECT * FROM guru ORDER BY nama ASC");

// ambil data siswa
$siswa = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Sekolah - SMKN 1 MAJA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* styling tabel */
    .table {
      border: 2px solid #ddd;
    }
    .table th, .table td {
      border: 1px solid #ccc !important;
      text-align: center;
      vertical-align: middle;
    }

    /* box saran autocomplete */
    .suggestion-box {
      position: relative;
      width: 100%;
    }
    .suggestions {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      z-index: 1000;
      background: #fff;
      border: 1px solid #ccc;
      border-top: none;
      max-height: 200px;
      overflow-y: auto;
    }
    .suggestions div {
      padding: 8px 10px;
      cursor: pointer;
    }
    .suggestions div.active, 
    .suggestions div:hover {
      background: #007bff;
      color: #fff;
    }
    .highlight {
      background: yellow !important;
      font-weight: bold;
    }

    /* warna tabel */
    thead th {
      background: linear-gradient(135deg, #0066cc, #0099ff);
      color: #fff;
    }
    tbody tr:nth-child(even) {
      background-color: #f2f9ff;
    }
    tbody tr:nth-child(odd) {
      background-color: #eaf5ff;
    }
  </style>
</head>
<body>
<div class="container py-4">

  <!-- Judul -->
  <h2 class="mb-4 text-center">Profil Sekolah</h2>

  <!-- Data Profil Sekolah -->
  <div class="card shadow-sm p-4 mb-5">
    <table class="table table-bordered">
      <tr><th>Nama Sekolah</th><td>SMKN 1 MAJA</td></tr>
      <tr><th>Alamat</th><td>Jl. Pasukan Sindangkasih</td></tr>
      <tr><th>Akreditasi</th><td>A</td></tr>
      <tr><th>Email</th><td>info@smkn1maja.sch.id</td></tr>
      <tr><th>No. Telp</th><td>(021) 12345678</td></tr>
    </table>
  </div>

  <!-- Visi & Misi -->
  <section id="visimisi" class="mb-5">
    <h3 class="text-center mb-4">Visi & Misi</h3>
    <div class="card shadow-sm border-0 p-4">
      <div class="card-body">
        <h5 class="fw-bold text-center">Visi</h5>
        <p class="fst-italic text-center">
          “Terwujudnya Lulusan SMK Negeri 1 Maja Yang Cerdas, Berakhlak Mulia, 
          Berdaya Saing Global, Dan Peduli Lingkungan”
        </p>
        
        <h5 class="fw-bold mt-4 text-center">Misi</h5>
        <ul class="text-start mx-auto" style="max-width: 800px;">
          <li>Mengembangkan kurikulum sekolah secara berkelanjutan.</li>
          <li>Mengembangkan proses pembelajaran dan pengembangan diri secara profesional.</li>
          <li>Mengembangkan sistem penilaian pendidikan berbasis kelas dan kompetensi.</li>
          <li>Meningkatkan kinerja pendidik dan tenaga kependidikan yang profesional.</li>
          <li>Mengembangkan sarana dan prasarana pendidikan.</li>
          <li>Mengembangkan kemitraan sekolah dengan berbagai pihak baik ke dalam maupun keluar lembaga.</li>
          <li>Menerapkan manajemen berbasis sekolah dan sistem manajemen mutu ISO 9001:2008.</li>
          <li>Membangun jiwa peserta didik yang kreatif, inovatif, sportif, dan wirausaha.</li>
          <li>Meningkatkan pengawasan dan evaluasi program pendidikan.</li>
          <li>Mengembangkan sekolah berbudaya lingkungan.</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Daftar Guru -->
  <h3 class="mb-3 text-center">Daftar Guru</h3>
  <div class="card shadow-sm p-4 mb-5">
    <div class="d-flex justify-content-center mb-3">
      <div class="input-group suggestion-box" style="max-width: 450px;">
        <input type="text" id="searchGuru" class="form-control" placeholder="Cari guru (NIP, Nama, Jabatan)...">
        <button class="btn btn-primary" id="btnGuru">Cari</button>
        <div id="suggestionsGuru" class="suggestions"></div>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered align-middle" id="guruTable">
        <thead>
          <tr>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $guru->fetch_assoc()): ?>
          <tr>
            <td><?= $row['NIP'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['jabatan'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Daftar Siswa -->
  <h3 class="mb-3 text-center">Daftar Siswa</h3>
  <div class="card shadow-sm p-4">
    <div class="d-flex justify-content-center mb-3">
      <div class="input-group suggestion-box" style="max-width: 450px;">
        <input type="text" id="searchSiswa" class="form-control" placeholder="Cari siswa (NIS, Nama, Kelas)...">
        <button class="btn btn-primary" id="btnSiswa">Cari</button>
        <div id="suggestionsSiswa" class="suggestions"></div>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered align-middle" id="siswaTable">
        <thead>
          <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $siswa->fetch_assoc()): ?>
          <tr>
            <td><?= $row['NIS'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['kelas'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Script Autocomplete + Search -->
<script>
function setupAutocomplete(inputId, suggestionId, tableId, buttonId) {
  const input = document.getElementById(inputId);
  const suggestionBox = document.getElementById(suggestionId);
  const table = document.getElementById(tableId);
  const button = document.getElementById(buttonId);

  let currentFocus = -1;

  function highlightRow(row) {
    row.scrollIntoView({behavior: "smooth", block: "center"});
    row.classList.add("highlight");
    setTimeout(() => row.classList.remove("highlight"), 3000);
  }

  function showSuggestions(keyword) {
    suggestionBox.innerHTML = "";
    currentFocus = -1;
    if(keyword.length < 2) return;

    let rows = table.querySelectorAll("tbody tr");
    let matches = [];

    rows.forEach(row => {
      let text = row.textContent.toLowerCase();
      if(text.includes(keyword)) {
        matches.push(row);
      }
    });

    matches.forEach(row => {
      let div = document.createElement("div");
      div.innerHTML = row.cells[0].textContent + " | " + row.cells[1].textContent + " | " + row.cells[2].textContent;
      div.addEventListener("click", function() {
        highlightRow(row);
        input.value = "";
        suggestionBox.innerHTML = "";
      });
      suggestionBox.appendChild(div);
    });
  }

  input.addEventListener("keyup", function(e) {
    let items = suggestionBox.getElementsByTagName("div");
    if(e.key === "ArrowDown" || e.key === "ArrowUp" || e.key === "Enter") {
      if(items.length === 0) return;

      if(e.key === "ArrowDown") {
        currentFocus++;
        if(currentFocus >= items.length) currentFocus = 0;
      } else if(e.key === "ArrowUp") {
        currentFocus--;
        if(currentFocus < 0) currentFocus = items.length-1;
      } else if(e.key === "Enter") {
        e.preventDefault();
        if(currentFocus > -1) {
          items[currentFocus].click();
          input.value = "";
        }
      }
      for(let i=0; i<items.length; i++) {
        items[i].classList.remove("active");
      }
      if(currentFocus > -1) items[currentFocus].classList.add("active");
    } else {
      showSuggestions(this.value.toLowerCase());
    }
  });

  button.addEventListener("click", function() {
    let keyword = input.value.toLowerCase();
    let rows = table.querySelectorAll("tbody tr");
    let found = false;

    rows.forEach(row => {
      let text = row.textContent.toLowerCase();
      if(text.includes(keyword)) {
        highlightRow(row);
        found = true;
      }
    });

    if(!found && keyword !== "") {
      alert("Data tidak ditemukan!");
    }
    input.value = ""; 
    suggestionBox.innerHTML = "";
  });

  document.addEventListener("click", function(e) {
    if(!suggestionBox.contains(e.target) && e.target !== input) {
      suggestionBox.innerHTML = "";
    }
  });
}

// aktifkan search untuk guru dan siswa
setupAutocomplete("searchGuru", "suggestionsGuru", "guruTable", "btnGuru");
setupAutocomplete("searchSiswa", "suggestionsSiswa", "siswaTable", "btnSiswa");
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>
