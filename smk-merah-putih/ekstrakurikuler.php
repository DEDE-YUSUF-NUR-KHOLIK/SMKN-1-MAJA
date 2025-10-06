<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<main class="container py-5">
  <h2 class="section-title">Ekstrakurikuler</h2>
  <p class="section-desc">Pengembangan minat dan bakat siswa melalui berbagai kegiatan.</p>
  <div class="row g-4">
    <?php
    $eks = [
      ['PMR', 'image/pmr.jpg','Ekstrakurikuler Palang Merah Remaja (PMR) SMKN 1 Maja adalah wadah bagi siswa untuk belajar kepedulian, kesehatan, dan keterampilan menolong. Anggota dilatih agar siap membantu dalam kegiatan sosial maupun keadaan darurat.','deskripsi/deskripsi-pmr.php'],
      ['PKS','image/pks.jpg','Ekstrakurikuler PKS SMKN 1 Maja adalah wadah bagi siswa untuk belajar kedisiplinan, tanggung jawab, dan ketertiban sekolah. Anggota PKS dilatih menjadi teladan dalam menjaga keamanan dan ketertiban di lingkungan sekolah.','deskripsi/deskripsi-pks.php'],
      ['PASKIBRA', 'image/paskibra.jpg','Ekstrakurikuler Paskibra SMKN 1 Maja adalah wadah pembinaan disiplin, tanggung jawab, dan jiwa nasionalisme. Anggotanya dilatih baris-berbaris serta ditugaskan sebagai pengibar bendera dalam setiap upacara.','deskripsi/deskripsi-paskibra.php'],
      ['PRAMUKA', 'image/pramuka.jpg','Pramuka SMKN 1 MAJA adalah wadah pembentukan karakter siswa melalui kegiatan disiplin, kerja sama, dan kepemimpinan, sekaligus menumbuhkan rasa cinta tanah air serta kepedulian sosial.','deskripsi/deskripsi-pramuka.php'],
      ['KESENIAN', 'image/kesenian.jpg','Kesenian adalah sarana ekspresi diri yang mencerminkan budaya, kreativitas, dan nilai kehidupan, serta berperan penting dalam membentuk karakter dan kebersamaan di kalangan siswa.','deskripsi/deskripsi-kesenian.php'],
      ['PENCAK SILAT', 'image/pencaksilat.jpg','Pencak Silat SMKN 1 MAJA adalah kegiatan ekstrakurikuler yang melatih bela diri, disiplin, dan sportivitas, sekaligus menjadi sarana melestarikan budaya bangsa.','deskripsi/deskripsi-pencaksilat.php'],
    ];
 foreach($eks as $e): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?php echo $e[1]; ?>" class="card-img-top" alt="Berita">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $e[0]; ?></h5>
                        <p class="card-text small text-secondary"><?php echo $e[2]; ?></p>
                        <a href="<?php echo $e[3];?>"
                        class="btn btn-sm btn-outline-primary" harf="#">Detail</a>
                    </div>
                </div>
            </div>
            
        <?php endforeach; ?>
</div>
</main>
<?php include 'footer.php'; ?>
