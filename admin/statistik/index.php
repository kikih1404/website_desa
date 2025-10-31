<?php
session_start();
include "../../config.php";

// Cek sesi login admin
if (!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

include "../../includes/header.php";

// Gunakan prepared statements untuk mengambil semua data
$stmt_dusun = mysqli_prepare($conn, "SELECT * FROM dusun_stats");
mysqli_stmt_execute($stmt_dusun);
$dusun = mysqli_stmt_get_result($stmt_dusun);

$stmt_pekerjaan = mysqli_prepare($conn, "SELECT * FROM pekerjaan_stats");
mysqli_stmt_execute($stmt_pekerjaan);
$pekerjaan = mysqli_stmt_get_result($stmt_pekerjaan);

$stmt_pendidikan = mysqli_prepare($conn, "SELECT * FROM pendidikan_stats");
mysqli_stmt_execute($stmt_pendidikan);
$pendidikan = mysqli_stmt_get_result($stmt_pendidikan);

$stmt_perkawinan = mysqli_prepare($conn, "SELECT * FROM perkawinan_stats");
mysqli_stmt_execute($stmt_perkawinan);
$perkawinan = mysqli_stmt_get_result($stmt_perkawinan);

$stmt_penduduk = mysqli_prepare($conn, "SELECT * FROM penduduk");
mysqli_stmt_execute($stmt_penduduk);
$penduduk = mysqli_stmt_get_result($stmt_penduduk);

?>
<style>
    body { background: #f8f9fa; }
    .card { border-radius: 15px; transition: 0.3s; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.15); }
    .card-header { font-weight: 600; font-size: 1.1rem; }
    table th, table td { vertical-align: middle; }
    .bg-pink { background-color: #ffb6c1!important; }
</style>

<div class="container py-5">
    <h2 class="mb-4 text-center fw-bold">📊 Statistik Desa</h2>

    <!-- Statistik Penduduk -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-people-fill me-2"></i>Statistik Penduduk</span>
            <a href="tambah.php?tabel=penduduk" class="btn btn-sm btn-light"><i class="bi bi-plus-circle"></i> Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tahun</th>
                        <th>Total</th>
                        <th>Laki-laki</th>
                        <th>Perempuan</th>
                        <th>KK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($penduduk)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['tahun']) ?></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($row['total']) ?></span></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['laki']) ?></span></td>
                        <td><span class="badge bg-pink"><?= htmlspecialchars($row['perempuan']) ?></span></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kk']) ?></span></td>
                        <td>
                            <a href="edit.php?tabel=penduduk&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal" 
                                data-tabel="penduduk" 
                                data-id="<?= htmlspecialchars($row['id']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik Dusun -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-house-fill me-2"></i>Statistik Dusun</span>
            <a href="tambah.php?tabel=dusun_stats" class="btn btn-sm btn-light"><i class="bi bi-plus-circle"></i> Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Dusun</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($dusun)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_dusun']) ?></td>
                        <td><span class="badge bg-success"><?= htmlspecialchars($row['jumlah']) ?></span></td>
                        <td>
                            <a href="edit.php?tabel=dusun_stats&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal" 
                                data-tabel="dusun_stats" 
                                data-id="<?= htmlspecialchars($row['id']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik Pekerjaan -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-briefcase-fill me-2"></i>Statistik Pekerjaan</span>
            <a href="tambah.php?tabel=pekerjaan_stats" class="btn btn-sm btn-light"><i class="bi bi-plus-circle"></i> Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Pekerjaan</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($pekerjaan)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['jenis_pekerjaan']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['jumlah']) ?></span></td>
                        <td>
                            <a href="edit.php?tabel=pekerjaan_stats&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal" 
                                data-tabel="pekerjaan_stats" 
                                data-id="<?= htmlspecialchars($row['id']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik Pendidikan -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-mortarboard-fill me-2"></i>Statistik Pendidikan</span>
            <a href="tambah.php?tabel=pendidikan_stats" class="btn btn-sm btn-light"><i class="bi bi-plus-circle"></i> Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Jenjang Pendidikan</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($pendidikan)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['jenjang']) ?></td>
                        <td><span class="badge bg-success"><?= htmlspecialchars($row['jumlah']) ?></span></td>
                        <td>
                            <a href="edit.php?tabel=pendidikan_stats&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal" 
                                data-tabel="pendidikan_stats" 
                                data-id="<?= htmlspecialchars($row['id']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik Perkawinan -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <span><i class="bi bi-heart-fill me-2"></i>Statistik Perkawinan</span>
            <a href="tambah.php?tabel=perkawinan_stats" class="btn btn-sm btn-light"><i class="bi bi-plus-circle"></i> Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Status Perkawinan</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($perkawinan)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($row['jumlah']) ?></span></td>
                        <td>
                            <a href="edit.php?tabel=perkawinan_stats&id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal" 
                                data-tabel="perkawinan_stats" 
                                data-id="<?= htmlspecialchars($row['id']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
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

<?php 
// Tutup prepared statements
mysqli_stmt_close($stmt_dusun);
mysqli_stmt_close($stmt_pekerjaan);
mysqli_stmt_close($stmt_pendidikan);
mysqli_stmt_close($stmt_perkawinan);
mysqli_stmt_close($stmt_penduduk);
mysqli_close($conn);
?>
