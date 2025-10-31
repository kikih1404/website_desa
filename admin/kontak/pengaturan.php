<?php
// admin/pengaturan.php
session_start();

// Perbaikan Jalur ke config.php (file ini ada di folder admin/)
require_once '../../config.php'; 

// Header admin
include '../includes/header.php'; 

// Ambil data pengaturan footer dari database
$query = "SELECT * FROM pengaturan_desa LIMIT 1"; 
$result = mysqli_query($conn, $query);
$footer_data = mysqli_fetch_assoc($result) ?? [];

// Data yang akan diedit
$data = $footer_data;
?>

<div class="container mt-5">
    <h2 class="mb-4">Edit Pengaturan Desa</h2>

    <?php if (isset($_SESSION['status_pengaturan'])): ?>
        <div class="alert alert-<?= $_SESSION['status_type'] ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['status_pengaturan']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php
        unset($_SESSION['status_pengaturan']);
        unset($_SESSION['status_type']);
    endif;
    ?>

    <form action="aksi_pengaturan.php" method="POST">
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Informasi Dasar</div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="nama_desa" class="form-label">Nama Desa</label>
                    <input type="text" class="form-control" id="nama_desa" name="nama_desa" 
                           value="<?= htmlspecialchars($data['nama_desa'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi_singkat" class="form-label">Deskripsi Singkat</label>
                    <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="3"><?= htmlspecialchars($data['deskripsi_singkat'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-success text-white">Detail Kontak</div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                    <input type="text" class="form-control" id="alamat_lengkap" name="alamat_lengkap" 
                           value="<?= htmlspecialchars($data['alamat_lengkap'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon" 
                           value="<?= htmlspecialchars($data['telepon'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Resmi</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">Embed Peta & Media Sosial</div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="embed_peta" class="form-label">URL Embed Peta (Hanya SRC Iframe)</label>
                    <textarea class="form-control" id="embed_peta" name="embed_peta" rows="3" 
                           placeholder="Contoh: https://www.google.com/maps/embed?pb=!1m18"><?= htmlspecialchars($data['embed_peta'] ?? '') ?></textarea>
                    <small class="form-text text-muted">Hanya masukkan URL yang ada di dalam atribut 'src' pada kode iframe Google Maps.</small>
                </div>
                <div class="mb-3">
                    <label for="link_whatsapp" class="form-label">Link WhatsApp</label>
                    <input type="url" class="form-control" id="link_whatsapp" name="link_whatsapp" 
                           value="<?= htmlspecialchars($data['link_whatsapp'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="link_facebook" class="form-label">Link Facebook</label>
                    <input type="url" class="form-control" id="link_facebook" name="link_facebook" 
                           value="<?= htmlspecialchars($data['link_facebook'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="link_instagram" class="form-label">Link Instagram</label>
                    <input type="url" class="form-control" id="link_instagram" name="link_instagram" 
                           value="<?= htmlspecialchars($data['link_instagram'] ?? '') ?>">
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg w-100 mb-5">Simpan Perubahan Pengaturan</button>
    </form>
</div>
