<?php
// Menggunakan require_once untuk file krusial
require_once 'config.php';
require_once 'includes/header.php'; 
require_once 'includes/navbar.php';

// Pastikan parameter ID ada di URL dan merupakan angka
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Gunakan prepared statement untuk keamanan (mencegah SQL Injection)
    $stmt = mysqli_prepare($conn, "SELECT * FROM umkm WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($umkm = mysqli_fetch_assoc($result)) {
        // Data produk ditemukan, tampilkan detailnya
?>
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="asset/uploads/<?= htmlspecialchars($umkm['gambar'] ?? ''); ?>" class="img-fluid rounded shadow" alt="<?= htmlspecialchars($umkm['nama_produk'] ?? ''); ?>">
        </div>
        <div class="col-md-6">
            <h1 class="mb-3"><?= htmlspecialchars($umkm['nama_produk'] ?? ''); ?></h1>
            <h4 class="text-success fw-bold mb-4">Rp <?= number_format($umkm['harga'] ?? 0, 0, ',', '.'); ?></h4>
            <p class="lead"><?= nl2br(htmlspecialchars($umkm['deskripsi'] ?? '')); ?></p>

            <hr class="my-4">

            <div class="seller-info">
                <h5><i class="bi bi-person-fill me-2"></i>Informasi Penjual</h5>
                <p><strong>Nama Penjual:</strong> <?= htmlspecialchars($umkm['nama_penjual'] ?? '-'); ?></p>
                
                <?php if (!empty($umkm['kontak_penjual'])): ?>
                    <a href="https://wa.me/<?= htmlspecialchars($umkm['kontak_penjual']); ?>" target="_blank" class="btn btn-success mt-3">
                        <i class="bi bi-whatsapp me-2"></i>Hubungi Penjual
                    </a>
                <?php else: ?>
                    <p class="text-muted">Kontak penjual tidak tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <a href="umkm.php" class="btn btn-secondary mt-5">← Kembali ke Daftar Produk</a>
</div>

<?php
    } else {
        // Produk tidak ditemukan
        echo "<div class='container my-5'><div class='alert alert-warning text-center'>Produk tidak ditemukan.</div></div>";
    }
    mysqli_stmt_close($stmt);
} else {
    // ID tidak valid
    echo "<div class='container my-5'><div class='alert alert-danger text-center'>ID produk tidak valid.</div></div>";
}

require_once 'includes/footer.php';
?>
</body>
</html>
