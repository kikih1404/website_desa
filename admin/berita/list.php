<?php
session_start();
include "../../config.php";

// Cek login
if(!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

include "../../includes/header.php";
?>

<div class="container mt-4">
	<h3><i class="bi bi-newspaper text-success"></i> Daftar Berita</h3>
	<a href="tambah.php" class="btn btn-success mb-3">
		<i class="bi bi-plus-circle"></i> Tambah Berita
	</a>

	<table class="table table-bordered table-hover shadow-sm">
		<thead class="table-success text-center">
			<tr>
				<th style="width:50px;">No.</th>
				<th style="width:60px;">ID</th>
				<th><i class="bi bi-card-text"></i> Judul</th>
				<th><i class="bi bi-calendar-event"></i> Tanggal</th>
				<th><i class="bi bi-person-circle"></i> Penulis</th>
				<th><i class="bi bi-image"></i> Gambar</th>
				<th><i class="bi bi-gear"></i> Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php
			// Menggunakan prepared statement untuk keamanan yang lebih baik
			$sql = "SELECT * FROM berita ORDER BY id DESC";
			$stmt = mysqli_prepare($conn, $sql);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
			
			$no = 1;
			while($row = mysqli_fetch_assoc($result)):
			?>
				<tr>
					<td class="text-center fw-bold"><?= $no++ ?></td>
					<td class="text-center"><?= $row['id'] ?></td>
					<td><?= htmlspecialchars($row['judul']) ?></td>
					<td class="text-center">
						<i class="bi bi-calendar-date text-muted"></i> <?= $row['tanggal'] ?>
					</td>
					<td class="text-center">
						<i class="bi bi-person text-primary"></i> <?= htmlspecialchars($row['penulis']) ?>
					</td>
					<td class="text-center">
						<?php if($row['gambar'] && file_exists("../../asset/uploads/".$row['gambar'])): ?>
							<img src="../../asset/uploads/<?= $row['gambar'] ?>" alt="" class="img-thumbnail" style="width: 80px; border-radius:6px;">
						<?php else: ?>
							<span class="text-muted"><i class="bi bi-image-alt"></i> No image</span>
						<?php endif; ?>
					</td>
					<td class="text-center">
						<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary me-1">
							<i class="bi bi-pencil-square"></i> Edit
						</a>
						<button class="btn btn-sm btn-danger btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $row['id'] ?>">
							<i class="bi bi-trash"></i> Hapus
						</button>
					</td>
				</tr>
			<?php endwhile; ?>
		</tbody>
	</table>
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
				Apakah Anda yakin ingin menghapus berita ini?
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
				<a id="confirmDelete" href="#" class="btn btn-danger">Hapus</a>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
	// Menangkap semua tombol hapus
	const deleteButtons = document.querySelectorAll('.btn-delete');
	const confirmDeleteLink = document.getElementById('confirmDelete');

	deleteButtons.forEach(button => {
		button.addEventListener('click', function() {
			// Mengambil ID dari atribut data-id
			const beritaId = this.getAttribute('data-id');
			// Mengatur URL tombol "Hapus" di modal
			confirmDeleteLink.href = `hapus.php?id=${beritaId}`;
		});
	});
});
</script>

