<?php
// umkm/index.php
// Halaman admin untuk mengelola data UMKM (tambah, edit, hapus)
// Ubah path untuk file config.php dan includes
include "../../config.php"; 
include "../../includes/header.php"; // Menggunakan "../" untuk kembali satu folder

$tabel = "umkm";
$sql = "SELECT * FROM umkm ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">
            <i class="bi bi-shop-window text-success"></i> Kelola UMKM
        </h3>
        <a href="tambah.php?tabel=<?= htmlspecialchars($tabel); ?>" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-success text-white">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Penjual</th>
                        <th>Kontak Penjual</th> <!-- Tambahan Kolom Kontak -->
                        <th class="text-center">Gambar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td class="text-center"><?= htmlspecialchars($no++ ?? ''); ?></td>
                        <td><?= htmlspecialchars($data['nama_produk'] ?? ''); ?></td>
                        <td>Rp <?= number_format($data['harga'] ?? 0, 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars($data['nama_penjual'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($data['kontak_penjual'] ?? '-'); ?></td> <!-- Tampilkan data kontak -->
                        <td class="text-center">
                            <?php if (!empty($data['gambar'])): ?>
                                <img src="../../../asset/uploads/<?= htmlspecialchars($data['gambar'] ?? ''); ?>" alt="Gambar Produk" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?tabel=<?= htmlspecialchars($tabel ?? ''); ?>&id=<?= htmlspecialchars($data['id'] ?? ''); ?>" class="btn btn-sm btn-warning mb-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="hapus.php?tabel=<?= htmlspecialchars($tabel ?? ''); ?>&id=<?= htmlspecialchars($data['id'] ?? ''); ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            Belum ada produk UMKM yang ditambahkan.
        </div>
    <?php endif; ?>
</div>


