<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kegiatan Maulid Nabi Muhammad SAW - SMKN 1 MAJA</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      background: #f8f9fa; /* abu muda serasi */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      max-width: 900px;
      padding: 30px;
      background: #ffffff;
      border-left: 8px solid #3528a7ff; /* hijau sekolah */
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      opacity: 0;
      transform: translateY(40px);
      animation: fadeInUp 1.5s ease forwards;
    }

    h1 {
      text-align: center;
      color: #3020c5ff; /* hijau utama */
      font-size: 2.2rem;
      margin-bottom: 20px;
      animation: glow 2s infinite alternate;
    }

    p {
      text-align: justify;
      font-size: 1.1rem;
      line-height: 1.7;
      color: #2c3e50; /* abu tua */
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to   { opacity: 1; transform: translateY(0); }
    }

   
      to {
        text-shadow: 0 0 15px #145a32, 0 0 30px #27ae60;
      }

    /* Tombol kontrol voice */
    .voice-btn {
      display: block;
      margin: 20px auto 0;
      padding: 10px 20px;
      background: #0d6efd; /* biru tombol */
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s;
    }
    .voice-btn:hover {
      background: #084298;
    }
     .btn-kembali {
    display: inline-block;
    margin-top: 30px;
    padding: 12px 25px;
    background-color: #e63946;
    color: #fff;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .btn-kembali:hover {
    background-color: #213488ff; /* hijau lebih gelap */
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transform: translateY(-2px);
  }
  </style>
</head>
<body>
  <div class="container">
    <h1 id="judul">Kegiatan Maulid Nabi Muhammad SAW di SMKN 1 MAJA</h1>
    <p>
      Dalam rangka memperingati Maulid Nabi Muhammad SAW, SMKN 1 MAJA menyelenggarakan kegiatan keagamaan 
      yang penuh makna dan kebersamaan. Acara ini diikuti oleh seluruh warga sekolah, mulai dari kepala sekolah, 
      guru, staf, hingga para siswa. Kegiatan diawali dengan pembacaan ayat suci Al-Qur’an, dilanjutkan dengan 
      shalawat Nabi dan tausiyah dari ustadz yang diundang khusus. Tausiyah berisi pesan-pesan tentang keteladanan 
      akhlak Rasulullah SAW, semangat menuntut ilmu, serta pentingnya menjaga ukhuwah islamiyah dalam kehidupan 
      sehari-hari. Selain itu, siswa-siswi turut berpartisipasi dengan menampilkan hadrah/Marawis, pembacaan 
      syair Maulid, dan doa bersama. Suasana semakin khidmat dengan lantunan shalawat yang menggema di lingkungan 
      sekolah. Melalui kegiatan ini, diharapkan seluruh keluarga besar SMKN 1 MAJA dapat meneladani akhlak mulia 
      Nabi Muhammad SAW, mempererat rasa kebersamaan, serta menumbuhkan semangat religius di lingkungan sekolah.
    </p>
  </script>
   <a href="../index.php" class="btn-kembali">Kembali</a>
</body>
</html>
