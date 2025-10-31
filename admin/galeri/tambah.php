<?php
session_start();
include "../../config.php";

if (!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

$error = '';
if (isset($_POST['simpan'])) {
	$judul = trim($_POST['judul']);
	$tanggal = $_POST['tanggal'];
	$tipe = $_POST['tipe'];
	$file = null;

	if ($tipe == 'foto') {
		// Tangani unggahan foto
		if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
			$allowed = ['jpg', 'jpeg', 'png', 'gif'];
			$filename = $_FILES['file']['name'];
			$filetmp = $_FILES['file']['tmp_name'];
			$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			if (in_array($ext, $allowed)) {
				$newname = uniqid() . '.' . $ext;
				$upload_path = "../../asset/uploads/" . $newname;
				if (move_uploaded_file($filetmp, $upload_path)) {
					$file = $newname;
				} else {
					$error = "Gagal mengunggah foto.";
				}
			} else {
				$error = "Format foto tidak didukung!";
			}
		} else {
			$error = "Foto harus diunggah.";
		}
	} elseif ($tipe == 'video') {
		// Tangani link video
		$file = trim($_POST['video_link']);
		if (empty($file)) {
			$error = "Link video tidak boleh kosong.";
		}
	} else {
		$error = "Tipe galeri tidak valid.";
	}

	if (empty($judul) || empty($tanggal)) {
		$error = "Judul dan tanggal tidak boleh kosong.";
	}

	if (!$error) {
		// Gunakan prepared statement untuk keamanan
		$sql = "INSERT INTO galeri (judul, tanggal, tipe, file) VALUES (?, ?, ?, ?)";
		$stmt = mysqli_prepare($conn, $sql);

		if ($stmt) {
			mysqli_stmt_bind_param($stmt, "ssss", $judul, $tanggal, $tipe, $file);
			if (mysqli_stmt_execute($stmt)) {
				header("Location: list.php");
				exit;
			} else {
				$error = "Gagal menyimpan ke database: " . mysqli_stmt_error($stmt);
			}
			mysqli_stmt_close($stmt);
		} else {
			$error = "Gagal menyiapkan statement: " . mysqli_error($conn);
		}
	}
}

include "../../includes/header.php";
?>

<div class="container mt-4">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h3><i class="bi bi-plus-circle text-success"></i> Tambah Galeri</h3>
		<a href="list.php" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>

	<?php if ($error): ?>
		<div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
	<?php endif; ?>

	<div class="card shadow-sm border-0 rounded-3">
		<div class="card-body">
			<form method="post" enctype="multipart/form-data">
				<div class="mb-3">
					<label for="judul" class="form-label">
						<i class="bi bi-type-bold"></i> Judul
					</label>
					<input type="text" name="judul" id="judul" class="form-control" required>
				</div>
				<div class="mb-3">
					<label for="tanggal" class="form-label">
						<i class="bi bi-calendar-date"></i> Tanggal
					</label>
					<input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
				</div>
				<div class="mb-3">
					<label class="form-label">
						<i class="bi bi-box-seam"></i> Tipe Galeri
					</label>
					<div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="tipe" id="tipeFoto" value="foto" checked>
							<label class="form-check-label" for="tipeFoto">Foto</label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="tipe" id="tipeVideo" value="video">
							<label class="form-check-label" for="tipeVideo">Video</label>
						</div>
					</div>
				</div>
				<div class="mb-3" id="form-foto">
					<label for="fileFoto" class="form-label">
						<i class="bi bi-image"></i> File Foto (jpg, png, gif)
					</label>
					<input type="file" name="file" id="fileFoto" class="form-control" accept=".jpg,.jpeg,.png,.gif">
				</div>
				<div class="mb-3 d-none" id="form-video">
					<label for="videoLink" class="form-label">
						<i class="bi bi-link-45deg"></i> Link Video
					</label>
					<input type="url" name="video_link" id="videoLink" class="form-control">
				</div>
				<div class="d-grid">
					<button type="submit" name="simpan" class="btn btn-success btn-lg">
						<i class="bi bi-save"></i> Simpan Galeri
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const tipeFoto = document.getElementById('tipeFoto');
	const tipeVideo = document.getElementById('tipeVideo');
	const formFoto = document.getElementById('form-foto');
	const formVideo = document.getElementById('form-video');
	const fileFotoInput = document.getElementById('fileFoto');
	const videoLinkInput = document.getElementById('videoLink');

	function toggleForm() {
		if (tipeFoto.checked) {
			formFoto.classList.remove('d-none');
			fileFotoInput.setAttribute('required', 'required');
			formVideo.classList.add('d-none');
			videoLinkInput.removeAttribute('required');
		} else {
			formFoto.classList.add('d-none');
			fileFotoInput.removeAttribute('required');
			formVideo.classList.remove('d-none');
			videoLinkInput.setAttribute('required', 'required');
		}
	}

	tipeFoto.addEventListener('change', toggleForm);
	tipeVideo.addEventListener('change', toggleForm);
	toggleForm();
});
</script>
