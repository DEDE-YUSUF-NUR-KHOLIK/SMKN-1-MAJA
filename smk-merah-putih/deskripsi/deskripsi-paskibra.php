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
    <h1 id="judul">Ekstrakurikuler PASKIBRA</h1>
    <p>
    Ekstrakurikuler Paskibra (Pasukan Pengibar Bendera) SMKN 1 Maja merupakan organisasi 
    siswa yang berperan penting dalam setiap upacara bendera di sekolah. 
    Paskibra tidak hanya melatih keterampilan baris-berbaris dan tata upacara, 
    tetapi juga membentuk karakter disiplin, tanggung jawab, serta semangat cinta tanah air.
    Melalui latihan rutin, anggota Paskibra dibina agar memiliki fisik yang kuat, 
    mental yang tangguh, serta jiwa kepemimpinan yang tinggi. Mereka juga dilatih bekerja sama dalam tim, 
    menjaga kekompakan, dan tampil percaya diri saat bertugas sebagai pengibar bendera maupun 
    dalam kegiatan resmi sekolah
    Selain itu, Paskibra SMKN 1 Maja juga menjadi simbol kebanggaan sekolah karena mengajarkan nilai nasionalisme, 
    kedisiplinan, dan rasa hormat terhadap bangsa dan negara. Dengan semangat “Disiplin, Tanggung Jawab, 
    dan Cinta Tanah Air”, Paskibra hadir untuk membentuk generasi muda yang berkarakter kuat dan berintegritas.
    </p>
  </script>
   <a href="../ekstrakurikuler.php" class="btn-kembali">Kembali</a>
</body>
</html>

