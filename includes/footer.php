<?php
// Pastikan koneksi dari config.php sudah ada
if (!isset($conn) || !$conn) {
    error_log("Koneksi database tidak tersedia di footer.");
    $desa = [
        'nama_desa' => 'Nama Desa',
        'deskripsi_singkat' => 'Deskripsi singkat desa belum diatur.',
        'pembuat' => 'Pemerintah Desa',
        'alamat_singkat' => 'Alamat belum diatur',
        'telepon' => '-',
        'email' => '-',
        'link_facebook' => '',
        'link_instagram' => '',
        'link_whatsapp' => '',
    ];
} else {
    $stmt = mysqli_prepare($conn, "SELECT nama_desa, deskripsi_singkat, pembuat, alamat_singkat, telepon, email, link_facebook, link_instagram, link_whatsapp FROM pengaturan_desa LIMIT 1");
    if ($stmt && mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        $desa = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if (!$desa) {
        $desa = [
            'nama_desa' => 'Nama Desa Default',
            'deskripsi_singkat' => 'Deskripsi singkat desa belum diatur.',
            'pembuat' => 'Pemerintah Desa',
            'alamat_singkat' => 'Alamat belum diatur',
            'telepon' => '-',
            'email' => '-',
            'link_facebook' => '',
            'link_instagram' => '',
            'link_whatsapp' => '',
        ];
    }

    foreach ($desa as $k => $v) {
        $desa[$k] = htmlspecialchars($v);
    }
}

$tahun = date("Y");
?>

<footer class="bg-success text-white py-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 col-12">
                <h5 class="fw-bold"><?= $desa['nama_desa']; ?></h5>
                <p class="small"><?= $desa['deskripsi_singkat']; ?></p>
            </div>

            <div class="col-md-4 col-12">
                <h5 class="fw-bold">Kontak</h5>
                <p class="mb-1"><i class="bi bi-geo-alt"></i> <?= $desa['alamat_singkat']; ?></p>
                <p class="mb-1"><i class="bi bi-telephone"></i> <?= $desa['telepon']; ?></p>
                <p class="mb-1"><i class="bi bi-envelope"></i> <?= $desa['email']; ?></p>
            </div>

            <div class="col-md-4 col-12">
                <h5 class="fw-bold">Ikuti Kami</h5>
                <div class="d-flex gap-2">
                    <?php if ($desa['link_facebook']) : ?>
                        <a href="<?= $desa['link_facebook']; ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle">
                            <i class="bi bi-facebook"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($desa['link_instagram']) : ?>
                        <a href="<?= $desa['link_instagram']; ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle">
                            <i class="bi bi-instagram"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($desa['link_whatsapp']) : ?>
                        <a href="<?= $desa['link_whatsapp']; ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <small>© <?= $tahun; ?> <?= $desa['nama_desa']; ?>. Semua Hak Dilindungi.</small>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init();
</script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Custom JS -->
<script src="asset/js/main.js"></script>
</body>
</html>

