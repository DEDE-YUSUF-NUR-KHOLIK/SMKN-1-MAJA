<?php
// db.php - Koneksi database MySQL

$host = "localhost";
$user = "root";
$pass = "";
$db   = "smk_merah_putih";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>


<?php include 'header.php'; ?>
<header class="hero">
  <div class="content">
    <div class="triangle"></div>
    <h1 class="display-5 fw-bold">SMKN 1 MAJA</h1>
    <p class="lead">Sekolah Maju, Berkualitas</p>
    <a href="#berita" class="btn btn-brand px-4 py-2 mt-2">Lihat Selengkapnya</a>
  </div>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Animasi fade in saat scroll */
    .fade-in {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 1s ease-out, transform 1s ease-out;
    }
    .fade-in.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</header>

<main class="container">
     <?php
// Ambil jumlah guru
$res_guru = $conn->query("SELECT COUNT(*) as total FROM guru");
$jumlah_guru = $res_guru->fetch_assoc()['total'];

// Ambil jumlah siswa
$res_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
$jumlah_siswa = $res_siswa->fetch_assoc()['total'];
?>

<!-- Jumlah Guru dan Siswa -->
<section id="statistik" class="py-5 text-center bg-light">
  <div class="row justify-content-center">
    <div class="col-md-4 fade-in">
      <div class="p-4 shadow-sm bg-white rounded">
        <h3 class="fw-bold">Jumlah Guru</h3>
        <p class="display-6 text-dark"><?= $jumlah_guru ?></p>
      </div>
    </div>
    <div class="col-md-4 mt-3 mt-md-0 fade-in">
      <div class="p-4 shadow-sm bg-white rounded">
        <h3 class="fw-bold">Jumlah Siswa</h3>
        <p class="display-6 text-dark"><?= $jumlah_siswa ?></p>
      </div>
    </div>
  </div>
</section>


  <!-- Berita -->
  <section id="berita" class="py-5">
    <h2 class="section-title">Berita Kegiatan</h2>
    <p class="section-desc">Informasi terbaru seputar kegiatan yang ada di SMKN 1 MAJA.</p>
    <div class="row g-4">
      <?php
      $berita = [
        ['Maulid Nabi Muhammad SAW', 'image/muludan.jpg', 'Peringatan maulid Nabi bersama semua Siswa Siswi SMKN 1 MAJA','deskripsi/deskripsi-maulid.php'],
        ['Senam Bersama', 'image/senam.jpg', 'Kegiatan senam kebugaran bersama agar menjaga kesahatan dan stamina Siswa Siswi semua','deskripsi/deskripsi-senam-bersama.php'],
        ['Berbagi Takjil', 'image/berbagi-takjil.jpg','Berbagi takkjil geratis di bulan Ramadhan dengan OSIS SMKN 1 MAJA','deskripsi/deskripsi-berbagi-takjil.php'],
      ];
        foreach($berita as $b): ?>
            <div class="col-md-4 fade-in">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?php echo $b[1]; ?>" class="card-img-top" alt="Berita">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $b[0]; ?></h5>
                        <p class="card-text small text-secondary"><?php echo $b[2]; ?></p>
                        <a href="<?php echo $b[3];?>"
                        class="btn btn-sm btn-outline-primary">Baca</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
  </section>

  <!-- Galeri -->
  <section id="galeri" class="py-5">
      <h2 class="section-title">Galeri Foto</h2>
      <p class="section-desc">Potret kegiatan sekolah kami.</p>
      <div id="carouselGaleri" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
              <?php
              $gals = [
                  'image/galeri1.jpg',
                  'image/galeri2.jpg',
                  'image/galeri3.jpg',
                  'image/galeri4.jpg'
              ];

              foreach ($gals as $i => $g) {
                  $active = $i === 0 ? ' active' : '';
                  echo '<div class="carousel-item' . $active . '">';
                  echo '<img src="' . $g . '" class="d-block w-100" alt="Galeri">';
                  echo '</div>';
              }
              ?>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#carouselGaleri" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#carouselGaleri" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
          </button>
      </div>
  </section>

</main>

<script>
  // Efek animasi muncul saat scroll
  const faders = document.querySelectorAll('.fade-in');
  const options = {
    threshold: 0.2
  };

  const observer = new IntersectionObserver(function(entries, observer) {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        entry.target.classList.add('show');
        observer.unobserve(entry.target);
      }
    });
  }, options);

  faders.forEach(fade => {
    observer.observe(fade);
  });
</script>

<?php include 'footer.php'; ?>
