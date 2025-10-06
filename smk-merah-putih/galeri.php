<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<main class="container py-5">
  <h2 class="section-title">Galeri Kegiatan</h2>
  <p class="section-desc">Kumpulan dokumentasi aktivitas siswa dan sekolah.</p>
  <div class="row g-4">
    <?php
    $imgs = ['image/galeri1.jpg', 
              'image/galeri2.jpg', 
              'image/galeri3.jpg', 
              'image/galeri4.jpg',
              'image/berbagi-takjil.jpg', 
              'image/kesenian.jpg', 
              'image/muludan.jpg', 
              'image/pks.jpg',
              'image/pmr.jpg', 
              'image/senam.jpg', 
              'image/pramuka.jpg', 
              'image/pencaksilat.jpg',
              'image/g1.jpg',
              'image/g2.jpg',
              'image/g3.jpg',
              'image/g4.jpg',
              'image/g5.jpg',
              'image/g6.jpg',
              'image/g7.jpg',
              'image/g8.jpg',
              'image/g9.jpg',
              'image/g10.jpg',
              'image/g11.jpg',
              'image/g12.jpg',

            ];
    foreach ($imgs as $g): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
          <img class="card-img-top" src="<?php echo $g; ?>" alt="Galeri">
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'footer.php'; ?>
