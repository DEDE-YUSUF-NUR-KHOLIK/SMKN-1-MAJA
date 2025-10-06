<?php include 'header.php'; include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<main class="container py-5">
    <h2 class="section-title">Kontak</h2>
    <p class="section-desc">
        Hubungi kami atau sampaikan saran Anda melalui formulir berikut.
    </p>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="p-4 border rounded-3 h-100">
                <h5 class="fw-bold mb-3">Alamat</h5>
                <p class="mb-2">SMKN 1 MAJA</p>
                <p class="mb-2">Jl. Pasukan Sindangkasih No.155, Maja Selatan, Kec. Maja, Kab. Majalengka, Jawa Barat</p>
                <p class="mb-2">Telepon: 0812-3456-7890</p>

                <div class="ratio ratio-16x9 rounded overflow-hidden">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15844.024315570883!2d108.301505!3d-6.8898742!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x46c05262df72c867!2sSmkn%201%20maja!5e0!3m2!1sid!2sid!4v1674029834497!5m2!1sid!2sid"
                        width="600" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="p-4 border rounded-3 h-100">
                <h5 class="fw-bold mb-3">Kotak Saran</h5>

                <?php if (isset($_GET['s']) && $_GET['s'] === 'ok'): ?>
                    <div class="alert alert-success">
                        Terima kasih, saran Anda telah tersimpan.
                    </div>
                <?php endif; ?>

                <form method="post" action="process_saran.php">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pesan/Saran</label>
                        <textarea name="pesan" class="form-control" rows="5" required></textarea>
                    </div>

                    <button class="btn btn-primary px-4">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
