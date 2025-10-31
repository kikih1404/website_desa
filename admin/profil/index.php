<?php
session_start();
include "../../config.php";

// Cek sesi login admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

// Ambil semua data dari tiap tabel profil
$sambutan   = mysqli_query($conn, "SELECT * FROM profil_desa ORDER BY id DESC");
$perangkat  = mysqli_query($conn, "SELECT * FROM perangkat_desa ORDER BY id DESC");
$visi_misi  = mysqli_query($conn, "SELECT * FROM visi_misi ORDER BY id DESC");
$geografis  = mysqli_query($conn, "SELECT * FROM letak_geografis ORDER BY id DESC");
$peta       = mysqli_query($conn, "SELECT * FROM peta_administratif ORDER BY id DESC");
$struktur   = mysqli_query($conn, "SELECT * FROM struktur_organisasi ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Profil Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 15px; transition: 0.3s; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.15); }
        .card-header { font-weight: 600; font-size: 1.1rem; }
        table th, table td { vertical-align: middle; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4 text-center"><i class="bi bi-gear-fill"></i> Kelola Profil Desa</h2>

    <!-- Sambutan Kepala Desa -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <span><i class="bi bi-person-badge"></i> Sambutan Kepala Desa</span>
            <a href="tambah.php?tabel=profil_desa" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Desa</th>
                        <th>Nama Kepala Desa</th>
                        <th>Sambutan</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($sambutan)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_desa']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kepala']) ?></td>
                        <td><?= htmlspecialchars(substr(strip_tags($row['sambutan']),0,50)) ?>...</td>
                        <td><?php if($row['foto']): ?><img src="../../asset/uploads/<?= htmlspecialchars($row['foto']) ?>" width="60" class="rounded"><?php endif; ?></td>
                        <td>
                            <?php if(!empty($row['id'])): ?>
                                <a href="edit.php?tabel=profil_desa&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal" 
                                    data-tabel="profil_desa" 
                                    data-id="<?= htmlspecialchars($row['id']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Perangkat Desa -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between">
            <span><i class="bi bi-people-fill"></i> Perangkat Desa</span>
            <a href="tambah.php?tabel=perangkat_desa" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($perangkat)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?php if($row['foto']): ?><img src="../../asset/uploads/<?= htmlspecialchars($row['foto']) ?>" width="60" class="rounded"><?php endif; ?></td>
                        <td>
                            <?php if(!empty($row['id'])): ?>
                                <a href="edit.php?tabel=perangkat_desa&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal" 
                                    data-tabel="perangkat_desa" 
                                    data-id="<?= htmlspecialchars($row['id']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Visi & Misi -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between">
            <span><i class="bi bi-lightbulb"></i> Visi & Misi</span>
            <a href="tambah.php?tabel=visi_misi" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Visi</th>
                        <th>Misi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($visi_misi)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars(substr(strip_tags($row['visi']),0,50)) ?>...</td>
                        <td><?= htmlspecialchars(substr(strip_tags($row['misi']),0,50)) ?>...</td>
                        <td>
                            <?php if(!empty($row['id'])): ?>
                                <a href="edit.php?tabel=visi_misi&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal" 
                                    data-tabel="visi_misi" 
                                    data-id="<?= htmlspecialchars($row['id']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Struktur Organisasi -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between">
            <span><i class="bi bi-diagram-3"></i> Struktur Organisasi</span>
            <a href="tambah.php?tabel=struktur_organisasi" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>File Struktur</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($struktur)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?php if($row['file_struktur']): ?><a href="../../asset/uploads/<?= htmlspecialchars($row['file_struktur']) ?>" target="_blank"><i class="bi bi-file-earmark-image"></i> Lihat</a><?php endif; ?></td>
                        <td>
                            <?php if(!empty($row['id'])): ?>
                                <a href="edit.php?tabel=struktur_organisasi&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal" 
                                    data-tabel="struktur_organisasi" 
                                    data-id="<?= htmlspecialchars($row['id']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Letak Geografis -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-secondary text-white d-flex justify-content-between">
            <span><i class="bi bi-geo-alt"></i> Letak Geografis</span>
            <a href="tambah.php?tabel=letak_geografis" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($geografis)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars(substr(strip_tags($row['deskripsi']),0,50)) ?>...</td>
                        <td>
                            <?php if(!empty($row['id'])): ?>
                                <a href="edit.php?tabel=letak_geografis&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal" 
                                    data-tabel="letak_geografis" 
                                    data-id="<?= htmlspecialchars($row['id']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Peta Administratif -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-warning text-white d-flex justify-content-between">
            <span><i class="bi bi-map"></i> Peta Administratif</span>
            <a href="tambah.php?tabel=peta_administratif" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>File Peta</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($peta)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?php if($row['file_peta']): ?><a href="../../asset/uploads/<?= htmlspecialchars($row['file_peta']) ?>" target="_blank"><i class="bi bi-file-earmark-image"></i> Lihat</a><?php endif; ?></td>
                        <td>
                            <?php if(!empty($row['id'])): ?>
                                <a href="edit.php?tabel=peta_administratif&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal" 
                                    data-tabel="peta_administratif" 
                                    data-id="<?= htmlspecialchars($row['id']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a id="confirmDelete" href="#" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    const confirmDeleteLink = document.getElementById('confirmDelete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabel = this.getAttribute('data-tabel');
            const id = this.getAttribute('data-id');
            confirmDeleteLink.href = `hapus.php?tabel=${tabel}&id=${id}`;
        });
    });
});
</script>

</body>
</html>
