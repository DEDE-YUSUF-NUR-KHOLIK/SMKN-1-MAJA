<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Jurusan - SMKN 1 MAJA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9fbfd;
    }
    .jurusan-card {
      transition: transform 0.3s, box-shadow 0.3s;
      border-radius: 12px;
      overflow: hidden;
    }
    .jurusan-card img {
      width: 100%;
      height: 180px;         /* tinggi fix biar rapi */
      object-fit: contain;   /* gambar masuk frame penuh */
      background: #fff;      /* kasih background putih biar gak ada ruang kosong hitam */
      padding: 10px;         /* jarak aman supaya logo ga kepotong */
    }
    .jurusan-card:hover {
      transform: translateY(-8px);
      box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
    }
    .judul {
      background: linear-gradient(135deg, #0066cc, #00ccff);
      color: white;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 30px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="judul">
    <h2>Jurusan di SMKN 1 MAJA</h2>
    <p class="mb-0">Berikut adalah program keahlian yang ada di sekolah kami</p>
  </div>

  <div class="row g-4">
    <!-- TKJ -->
    <div class="col-md-6 col-lg-3">
      <div class="card jurusan-card h-100">
        <img src="image/tkj.jpg" alt="Jurusan TKJ">
        <div class="card-body text-center">
          <h5 class="fw-bold">Teknik Komputer & Jaringan (TKJ)</h5>
          <p>Mempelajari jaringan komputer, perakitan, troubleshooting, dan administrasi server. Lulusannya siap bekerja di bidang IT support dan networking.</p>
        </div>
      </div>
    </div>

    <!-- RPL -->
    <div class="col-md-6 col-lg-3">
      <div class="card jurusan-card h-100">
        <img src="image/rpl.jpg" alt="Jurusan RPL">
        <div class="card-body text-center">
          <h5 class="fw-bold">Rekayasa Perangkat Lunak (RPL)</h5>
          <p>Fokus pada pemrograman, desain aplikasi, dan pengembangan software berbasis desktop, mobile, dan web. Lulusannya dapat menjadi programmer atau software engineer.</p>
        </div>
      </div>
    </div>

    <!-- TAV -->
    <div class="col-md-6 col-lg-3">
      <div class="card jurusan-card h-100">
        <img src="image/tav.jpg" alt="Jurusan TAV">
        <div class="card-body text-center">
          <h5 class="fw-bold">Teknik Audio Video (TAV)</h5>
          <p>Berfokus kepada perakitan sound aktif/pasif, dan belajar tentang keselarasan nada atau suara yang dihasilkan dari perangkat tersebut. Lulusan bisa menjadi teknisi audio atau video.</p>
        </div>
      </div>
    </div>

    <!-- ATPH -->
    <div class="col-md-6 col-lg-3">
      <div class="card jurusan-card h-100">
        <img src="image/atph.jpg" alt="Jurusan ATPH">
        <div class="card-body text-center">
          <h5 class="fw-bold">Agribisnis Tanaman Pangan & Hortikultura (ATPH)</h5>
          <p>Fokus kepada pengembangan pertanian berstandar nasional, seperti tanaman hidroponik, hortikultura, dan lain-lain. Lulusannya bisa bekerja di bidang pertanian modern atau wirausaha.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer.php'; ?>
