<?php
// admin/pesan/pesan_kontak.php
session_start();

// --- Autentikasi admin (opsional, tambahkan jika ada sistem login) ---

// 1. Perbaikan jalur ke config.php (keluar dari /pesan -> keluar dari /admin -> ke root)
require_once '../../config.php';

// 2. Perbaikan jalur ke header admin (asumsi ada di admin/includes/header.php)
include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="mb-4">Kelola Pesan Kontak</h2>

    <?php
    // Tampilkan pesan status (misalnya setelah hapus)
    if (isset($_SESSION['status_pesan'])): ?>
        <div class="alert alert-<?= $_SESSION['status_type'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['status_pesan']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php
        unset($_SESSION['status_pesan'], $_SESSION['status_type']);
    endif;
    ?>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th width="50">ID</th>
                    <th width="200">Nama Pengirim</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th width="180">Tanggal Kirim</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Ambil semua pesan dari database (terbaru dulu)
                $query = "SELECT * FROM kontak_pesan ORDER BY tanggal_kirim DESC";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0):
                    while ($pesan = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center"><?= htmlspecialchars($pesan['id']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($pesan['nama']) ?></strong><br>
                                <small class="text-muted">Pesan: <?= htmlspecialchars(substr($pesan['pesan'], 0, 50)) ?>...</small>
                            </td>
                            <td><?= htmlspecialchars($pesan['email']) ?></td>
                            <td><?= htmlspecialchars($pesan['subjek']) ?></td>
                            <td class="text-center"><?= htmlspecialchars(date('d M Y, H:i', strtotime($pesan['tanggal_kirim']))) ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white mb-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalPesan<?= $pesan['id'] ?>">
                                    Lihat
                                </button>
                                <a href="hapus_pesan.php?id=<?= urlencode($pesan['id']) ?>" 
                                   class="btn btn-sm btn-danger mb-1"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                        <!-- Modal detail pesan -->
                        <div class="modal fade" id="modalPesan<?= $pesan['id'] ?>" tabindex="-1" aria-labelledby="modalPesanLabel<?= $pesan['id'] ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalPesanLabel<?= $pesan['id'] ?>">
                                            Pesan dari <?= htmlspecialchars($pesan['nama']) ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Subjek:</strong> <?= htmlspecialchars($pesan['subjek']) ?></p>
                                        <p><strong>Email:</strong> <?= htmlspecialchars($pesan['email']) ?></p>
                                        <p><strong>Tanggal:</strong> <?= htmlspecialchars(date('d M Y, H:i', strtotime($pesan['tanggal_kirim']))) ?></p>
                                        <hr>
                                        <p><strong>Isi Pesan:</strong></p>
                                        <p style="white-space: pre-wrap;"><?= nl2br(htmlspecialchars($pesan['pesan'])) ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php 
                    endwhile;
                else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pesan kontak yang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
